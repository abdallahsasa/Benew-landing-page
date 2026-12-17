<?php

namespace Tests\Feature;

use App\Models\CaseImage;
use App\Models\ClinicalCase;
use App\Models\MedicalServiceImage;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomepageMediaTest extends TestCase
{
    use RefreshDatabase;

    private const CASES = '/api/v1/admin/case-results';
    private const SERVICES = '/api/v1/admin/medical-services/';

    public function test_homepage_renders_the_updated_about_text_and_contact_links(): void
    {
        config(['clinic' => array_replace(config('clinic'), [
            'website' => 'https://benewclinic.net/',
            'email' => 'info@benewclinic.net',
            'phone' => '+905065444446',
            'phone_secondary' => '+905065444447',
        ])]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Benew is a medical center in Istanbul.')
            ->assertSee('href="https://benewclinic.net/"', false)
            ->assertSee('href="mailto:info@benewclinic.net"', false)
            ->assertSee('href="tel:+905065444446"', false)
            ->assertSee('href="tel:+905065444447"', false)
            ->assertSee('data-language="it"', false)
            ->assertDontSee('id="clinicAddressLink"', false);
    }

    public function test_case_lifecycle_preserves_each_photo_and_only_shows_complete_published_pairs(): void
    {
        $this->seed();
        Storage::fake('public');
        $this->get('/')
            ->assertDontSee('id="servicesSection"', false)
            ->assertSee('Explore Every Service & How It Works')
            ->assertSee('id="whoWeAreSection"', false);

        $this->postJson(self::CASES)->assertUnauthorized();
        $this->actingAs(User::firstOrFail());
        $draft = ['title' => 'Case A', 'display_order' => 10, 'published' => '0'];
        $this->post(self::CASES, $draft + ['before' => $this->upload('Before A')])
            ->assertCreated()->assertJsonPath('data.after', null);
        $case = ClinicalCase::firstOrFail();
        $originalBefore = $case->before;
        $firstUrl = self::CASES.'/'.$case->id;
        $published = array_replace($draft, ['published' => '1']);
        $this->get('/')->assertDontSee('id="servicesSection"', false);
        $this->patchJson($firstUrl, $published)
            ->assertUnprocessable()->assertJsonValidationErrors('published');

        $this->post($firstUrl, $published + ['_method' => 'PATCH', 'after' => $this->upload('After A')])
            ->assertOk()->assertJsonPath('data.before.alt_en', 'Before A')->assertJsonPath('data.after.alt_en', 'After A');
        $originalAfter = $case->refresh()->after;
        $this->assertSame($originalBefore, $case->before);
        $this->get('/')->assertSee('Case Results')->assertDontSee('<button data-case-next', false)
            ->assertDontSee('serviceButtonsGrid')->assertDontSee('Book This Treatment')
            ->assertSee('id="heroServicesTrack"', false);

        $this->post(self::CASES, [
            'title' => 'Case B', 'display_order' => 2, 'published' => '1',
            'before' => $this->upload('Before B'), 'after' => $this->upload('After B'),
        ])->assertCreated();
        $this->get('/')->assertSee('<button data-case-next', false)
            ->assertSeeInOrder(['After B', 'Before B', 'After A', 'Before A']);

        $this->post($firstUrl, $published + ['_method' => 'PATCH', 'before' => $this->upload('Replacement A')])
            ->assertOk()->assertJsonPath('data.before.alt_en', 'Replacement A');
        $this->assertSame($originalAfter, $case->refresh()->after);

        $this->patchJson($firstUrl, $published + ['before' => ['action' => 'remove']])
            ->assertOk()->assertJsonPath('data.published', false)->assertJsonPath('data.after.alt_en', 'After A');
        $this->assertSame($originalAfter, $case->refresh()->after);
        $this->get('/admin')->assertOk()->assertSee('After A');
        $this->get('/')->assertDontSee('After A')->assertDontSee('<button data-case-next', false);
        $second = ClinicalCase::where('title', 'Case B')->firstOrFail();
        Storage::disk('public')->delete($second->after['path']);
        $this->get('/')->assertDontSee('id="servicesSection"', false);
        $this->patchJson(self::CASES.'/'.$second->id, ['title' => 'Case B', 'display_order' => 2, 'published' => false])->assertOk();
        $this->deleteJson($firstUrl)->assertOk();
        $this->assertModelMissing($case);
    }

    public function test_plastic_surgery_cases_appear_in_their_own_gallery(): void
    {
        $this->seed();
        Storage::fake('public');
        $this->actingAs(User::firstOrFail());

        foreach (['dental' => 'Dental', 'plastic_surgery' => 'Plastic'] as $category => $label) {
            $this->post(self::CASES, [
                'title' => $label, 'category' => $category, 'display_order' => 0, 'published' => '1',
                'before' => $this->upload($label.' Before'), 'after' => $this->upload($label.' After'),
            ])->assertCreated()->assertJsonPath('data.category', $category);
        }

        $this->get('/')->assertOk()
            ->assertSee('href="#plasticSurgerySection"', false)
            ->assertSeeInOrder(['id="servicesSection"', 'Dental After', 'id="plasticSurgerySection"', 'Plastic After'], false)
            ->assertDontSee('>YouTube</a>', false);
    }

    public function test_library_images_remain_available_when_shared_and_detached(): void
    {
        $this->seed();
        $disk = Storage::fake('public');
        $service = Service::firstOrFail();
        $this->actingAs(User::firstOrFail());
        $upload = $this->upload('Original');
        $beforeId = $this->post('/api/v1/admin/services/'.$service->id.'/cases', ['images' => [$upload['file']]])
            ->assertCreated()->json('data.0.id');
        $legacy = CaseImage::findOrFail($beforeId);
        $selection = ['action' => 'library', 'media_id' => $legacy->id, 'alt_en' => 'Library photo'];
        $request = ['title' => 'Matched case', 'display_order' => 0, 'published' => '1', 'before' => $selection];
        $this->post(self::CASES, $request + ['after' => $selection], ['Accept' => 'application/json'])
            ->assertUnprocessable()->assertJsonValidationErrors('published');
        $this->post(self::CASES, $request + ['after' => $this->upload('After')])->assertCreated();
        $this->patchJson(self::SERVICES.'hair', ['photo' => $selection])->assertOk();
        $this->deleteJson('/api/v1/admin/cases/'.$legacy->id)->assertOk();
        $disk->assertExists($legacy->image_path);

        $this->patchJson(self::SERVICES.'hair', ['photo' => ['action' => 'remove']])->assertOk();
        $this->get('/')->assertSee('Library photo');
        $disk->assertExists($legacy->image_path);
    }

    public function test_four_service_images_and_lead_interests_are_independent(): void
    {
        $this->seed();
        Storage::fake('public');
        $this->patchJson(self::SERVICES.'dental')->assertUnauthorized();
        $this->actingAs(User::firstOrFail());
        $interests = [
            'dental' => 'Dental Surgery & Cosmetic Dentistry',
            'hair' => 'Hair Restoration & Transplantation',
            'plastic' => 'Plastic Surgery Consultation',
            'spine' => 'Spine Health & Advanced Spinal Surgery',
        ];
        foreach ($interests as $key => $interest) {
            $this->post(self::SERVICES.$key, ['_method' => 'PATCH', 'photo' => $this->upload($key.' photo')])
                ->assertOk()->assertJsonPath('data.alt_en', $key.' photo')->assertJsonPath('data.alt_ar', 'صورة');
            $this->postJson('/api/v1/leads', [
                'full_name' => 'Local Test', 'phone' => '123456', 'service_interest' => $interest,
            ])->assertCreated();
            $this->assertDatabaseHas('leads', ['service_interest' => $interest]);
        }

        $this->get('/')->assertSeeInOrder(['dental photo', 'hair photo', 'plastic photo', 'spine photo'])
            ->assertSee('data-consultation-interest="Plastic Surgery Consultation"', false);
        $originalSpine = MedicalServiceImage::findOrFail('spine')->photo;
        $this->patchJson(self::SERVICES.'hair', ['photo' => ['action' => 'remove']])->assertOk();
        $this->assertSame($originalSpine, MedicalServiceImage::findOrFail('spine')->photo);
        $this->get('/')->assertDontSee('hair photo')->assertSee('spine photo');
    }

    public function test_uploaded_images_are_served_without_storage_symlink(): void
    {
        $this->seed();
        Storage::fake('public');
        $this->actingAs(User::firstOrFail());

        $service = Service::firstOrFail();
        $caseUrl = $this->post('/api/v1/admin/services/'.$service->id.'/cases', ['images' => [$this->upload('Case')['file']]])
            ->assertCreated()->json('data.0.image_url');
        $casePath = parse_url($caseUrl, PHP_URL_PATH);
        $this->get($casePath)
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $homepageUrl = $this->post(self::SERVICES.'dental', ['_method' => 'PATCH', 'photo' => $this->upload('Dental')])
            ->assertOk()->json('data.url');
        $homepagePath = parse_url($homepageUrl, PHP_URL_PATH);
        $homepageResponse = $this->get($homepagePath)
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringStartsWith("\x89PNG\r\n\x1a\n", $homepageResponse->streamedContent());

        $this->get('/storage/homepage-media/nonexistent.png')->assertNotFound();
        $this->get('/storage/homepage-media/bad.php')->assertForbidden();
    }

    private function upload(string $alt): array
    {
        return [
            'action' => 'upload',
            'alt_en' => $alt,
            'alt_ar' => 'صورة',
            'file' => UploadedFile::fake()->createWithContent('photo.png', base64_decode(
                'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADElEQVR4nGOINGsBAAH/ARQaJU87AAAAAElFTkSuQmCC'
            )),
        ];
    }
}
