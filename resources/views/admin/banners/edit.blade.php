@extends('admin.layout')

@section('title', 'Éditer Bannière')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.banners.index') }}" class="text-indigo-600 hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold mt-3 mb-6">Éditer la bannière</h1>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.banners.update', $banner) }}" enctype="multipart/form-data" class="bg-white rounded-xl shadow p-6 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Images existantes</label>
            @if($banner->images->count() > 0)
                <div class="grid grid-cols-3 gap-4 mb-4">
                    @foreach($banner->images as $imageIndex => $image)
                        <div class="relative border-2 rounded-lg p-2 {{ $image->is_primary ? 'border-green-500' : 'border-gray-200' }}">
                            <img src="{{ Storage::url($image->path) }}" class="w-full h-32 object-cover rounded" alt="Banner">
                            @if($image->is_primary)
                                <span class="absolute top-2 left-2 bg-green-500 text-white text-xs px-2 py-1 rounded">Principale</span>
                            @endif
                            <div class="mt-2 flex items-center justify-between">
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="primary_image_index" value="{{ $imageIndex }}" {{ $image->is_primary ? 'checked' : '' }} class="mr-2">
                                    <span class="text-xs">Principale</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" name="delete_images[]" value="{{ $image->id }}" class="mr-2">
                                    <span class="text-xs text-red-600">Supprimer</span>
                                </label>
                            </div>
                            <input type="hidden" name="existing_images[]" value="{{ $image->id }}">
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500 mb-4">Aucune image. L'ancienne image unique est utilisée.</p>
                @if($banner->image_path)
                    <div class="mb-4">
                        <img src="{{ Storage::url($banner->image_path) }}" class="w-32 h-20 object-cover rounded border-2 border-gray-200" alt="Banner">
                        <p class="text-xs text-gray-500 mt-1">Ancienne image unique</p>
                    </div>
                @endif
            @endif
            
            <div class="mt-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Ajouter de nouvelles images</label>
                <input type="file" name="images[]" accept="image/*" multiple class="w-full border-gray-300 rounded-lg">
                <p class="text-xs text-gray-500 mt-1">Taille recommandée: 1600x600. Vous pouvez sélectionner plusieurs images.</p>
                <div id="new-image-preview" class="mt-4 grid grid-cols-3 gap-4"></div>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Lien (optionnel)</label>
            <input type="url" name="link_url" value="{{ old('link_url', $banner->link_url) }}" class="w-full border-gray-300 rounded-lg" placeholder="https://...">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Ordre</label>
                <input type="number" name="order" value="{{ old('order', $banner->order) }}" class="w-full border-gray-300 rounded-lg">
            </div>

            <div class="flex items-center mt-6">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $banner->is_active) ? 'checked' : '' }} class="w-5 h-5 text-green-600 border-gray-300 rounded">
                <label for="is_active" class="ml-3 text-sm font-medium text-gray-700">Activer</label>
            </div>
        </div>

        {{-- Traductions --}}
        <div class="border border-gray-200 rounded-lg p-6 mt-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Traductions</h3>
            
            @foreach($availableLocales as $locale)
                @php
                    $translation = $banner->translations->where('locale', $locale)->first();
                @endphp
                <div class="mb-6 pb-6 border-b border-gray-100 last:border-0 last:pb-0 last:mb-0">
                    <h4 class="text-md font-semibold text-gray-800 mb-4">{{ strtoupper($locale) }}</h4>
                    
                    <div class="space-y-4">
                        <!-- Title -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Titre <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="translations[{{ $loop->index }}][title]" 
                                   value="{{ old("translations.{$loop->index}.title", $translation?->title ?? '') }}"
                                   class="w-full border-gray-300 rounded-lg px-4 py-3"
                                   required>
                            @error("translations.{$loop->index}.title")
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Slug -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Slug (optionnel)
                            </label>
                            <input type="text" 
                                   name="translations[{{ $loop->index }}][slug]" 
                                   value="{{ old("translations.{$loop->index}.slug", $translation?->slug ?? '') }}"
                                   class="w-full border-gray-300 rounded-lg px-4 py-3">
                            @error("translations.{$loop->index}.slug")
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <input type="hidden" name="translations[{{ $loop->index }}][locale]" value="{{ $locale }}">
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex space-x-4 mt-6">
            <button type="submit" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-bold">
                <i class="fas fa-save mr-2"></i>Enregistrer les modifications
            </button>
            <a href="{{ route('admin.banners.index') }}" class="px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 font-bold">
                Annuler
            </a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.querySelector('input[name="images[]"]');
    const previewDiv = document.getElementById('new-image-preview');
    
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            previewDiv.innerHTML = '';
            
            const files = Array.from(e.target.files);
            files.forEach((file) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'w-full h-32 object-cover rounded-lg border-2 border-gray-200';
                    previewDiv.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        });
    }
});
</script>
@endsection
