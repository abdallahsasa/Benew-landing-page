<div class="rounded-xl border border-purple-100 p-4 space-y-3">
    <h3 class="font-bold text-[#1E083B]" x-text="{{ $label }}"></h3>
    <template x-if="({{ $field }}).url">
        <img :src="({{ $field }}).url" :alt="({{ $field }})['alt_' + lang]" class="w-full max-h-60 rounded-lg bg-purple-50 object-contain">
    </template>
    <label class="block text-sm">
        <span class="font-semibold" x-text="lang==='ar' ? 'رفع صورة أو استبدالها' : 'Upload or replace image'"></span>
        <input type="file" accept="image/jpeg,image/png,image/webp" class="block w-full mt-1 text-sm"
            @change="chooseHomepageUpload({{ $field }}, $event)">
    </label>
    <label x-show="homepageLibrary().length" class="block text-sm">
        <span class="font-semibold" x-text="lang==='ar' ? 'اختر من صور الحالات' : 'Choose from case image library'"></span>
        <select class="block w-full border rounded-lg mt-1 px-2 py-1.5" :value="({{ $field }}).media_id || ''"
            @change="chooseHomepageLibrary({{ $field }}, $event.target.value)">
            <option value="" x-text="lang==='ar' ? 'اختر صورة' : 'Choose an image'"></option>
            <template x-for="image in homepageLibrary()" :key="image.id">
                <option :value="image.id" x-text="image.label[lang]"></option>
            </template>
        </select>
    </label>
    <div class="grid sm:grid-cols-2 gap-3">
        <label class="block text-sm">
            <span x-text="lang==='ar' ? 'النص البديل بالإنجليزية' : 'English alt text'"></span>
            <input x-model="({{ $field }}).alt_en" maxlength="255" dir="ltr" class="block w-full border rounded-lg mt-1 px-2 py-1.5">
        </label>
        <label class="block text-sm">
            <span x-text="lang==='ar' ? 'النص البديل بالعربية' : 'Arabic alt text'"></span>
            <input x-model="({{ $field }}).alt_ar" maxlength="255" dir="rtl" class="block w-full border rounded-lg mt-1 px-2 py-1.5">
        </label>
    </div>
    <button type="button" x-show="({{ $field }}).url" @click="removeHomepagePhoto({{ $field }})" class="text-sm text-red-700 font-semibold"
        x-text="lang==='ar' ? 'إزالة الصورة' : 'Remove image'"></button>
</div>