<div x-show="tab==='results'" x-cloak class="bg-white rounded-2xl shadow-sm border border-purple-100/80 p-4 sm:p-6 space-y-5">
    <div class="flex flex-wrap gap-3 items-center justify-between">
        <h2 class="text-lg font-bold" x-text="lang==='ar' ? 'نتائج الحالات' : 'Case Results'"></h2>
        <button type="button" :disabled="homepageBusy" @click="editHomepageCase()" class="rounded-xl bg-[#2B0C54] text-white px-4 py-2 text-sm font-bold"
            x-text="lang==='ar' ? 'حالة جديدة' : 'New case'"></button>
    </div>
    <ul class="divide-y divide-purple-100">
        <template x-for="record in caseResults" :key="record.id">
            <li class="flex flex-wrap items-center justify-between gap-2 py-2">
                <span>
                    <strong x-text="record.title"></strong>
                    <span class="text-sm text-gray-600" x-text="' · ' + record.display_order + ' · ' + (record.published ? (lang==='ar' ? 'منشورة' : 'Published') : (lang==='ar' ? 'مسودة' : 'Draft'))"></span>
                </span>
                <span class="flex gap-4 text-sm font-semibold">
                    <button type="button" :disabled="homepageBusy" @click="editHomepageCase(record)" class="text-purple-800" x-text="lang==='ar' ? 'تعديل' : 'Edit'"></button>
                    <button type="button" :disabled="homepageBusy" @click="deleteHomepageCase(record)" class="text-red-700" x-text="lang==='ar' ? 'حذف' : 'Delete'"></button>
                </span>
            </li>
        </template>
    </ul>

    <template x-if="caseEditor">
        <form @submit.prevent="saveHomepageCase" class="space-y-4">
            <fieldset :disabled="homepageBusy" class="space-y-4">
                <div class="grid sm:grid-cols-2 gap-4">
                    <label class="block text-sm font-semibold">
                        <span x-text="lang==='ar' ? 'اسم الحالة' : 'Case name'"></span>
                        <input required maxlength="255" x-model="caseEditor.title" class="block mt-1 w-full border rounded-xl px-3 py-2">
                    </label>
                    <label class="block text-sm font-semibold">
                        <span x-text="lang==='ar' ? 'ترتيب العرض' : 'Display order'"></span>
                        <input required min="0" max="2147483647" type="number" x-model="caseEditor.display_order" class="block mt-1 w-full border rounded-xl px-3 py-2">
                    </label>
                </div>
                <label class="block text-sm font-semibold">
                    <span x-text="lang==='ar' ? 'التخصص' : 'Specialty'"></span>
                    <select x-model="caseEditor.category" class="block mt-1 w-full border rounded-xl px-3 py-2">
                        <option value="dental" x-text="lang==='ar' ? 'طب الأسنان' : 'Dental'"></option>
                        <option value="plastic_surgery" x-text="lang==='ar' ? 'جراحة التجميل' : 'Plastic Surgery'"></option>
                    </select>
                </label>
                <div class="grid md:grid-cols-2 gap-4">
                    @include('admin.homepage.photo-field', ['field' => 'caseEditor.before', 'label' => "lang==='ar' ? 'قبل' : 'Before'"])
                    @include('admin.homepage.photo-field', ['field' => 'caseEditor.after', 'label' => "lang==='ar' ? 'بعد' : 'After'"])
                </div>
                <label class="block text-sm font-semibold">
                    <input type="checkbox" x-model="caseEditor.published">
                    <span x-text="lang==='ar' ? 'منشورة' : 'Published'"></span>
                </label>
                <button class="rounded-xl bg-[#2B0C54] text-white px-4 py-2 text-sm font-bold" x-text="lang==='ar' ? 'حفظ الحالة' : 'Save case'"></button>
            </fieldset>
        </form>
    </template>
</div>

<div x-show="tab==='medical'" x-cloak class="bg-white rounded-2xl shadow-sm border border-purple-100/80 p-4 sm:p-6 space-y-5">
    <h2 class="text-lg font-bold" x-text="lang==='ar' ? 'خدماتنا الطبية' : 'Our Medical Services'"></h2>
    <div class="grid md:grid-cols-2 gap-4">
        @foreach (config('medical-services') as $key => $service)
            <form @submit.prevent="saveMedicalPhoto('{{ $key }}')">
                <fieldset :disabled="homepageBusy" class="space-y-3">
                    @include('admin.homepage.photo-field', [
                        'field' => "medicalPhotos.$key",
                        'label' => Illuminate\Support\Js::from(['en' => $service['title_en'], 'ar' => $service['title_ar']])->toHtml().'[lang]',
                    ])
                    <button class="rounded-xl bg-[#2B0C54] text-white px-4 py-2 text-sm font-bold" x-text="lang==='ar' ? 'حفظ الصورة' : 'Save image'"></button>
                </fieldset>
            </form>
        @endforeach
    </div>
</div>
