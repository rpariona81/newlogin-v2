{{-- Variables: $action (URL), $category (Catalog o null) --}}
<form method="POST" action="{{ $action }}" novalidate>
    @csrf
    @if ($category)
        @method('PUT')
    @endif

    <div class="row g-6 mb-8">
        <div class="col-md-8">
            <x-manager.field name="catalog_name" label="Nombre" :value="$category?->catalog_name" maxlength="255" required />
        </div>
        <div class="col-md-4">
            <x-manager.field name="catalog_code" label="Código" :value="$category?->catalog_code" maxlength="50" />
        </div>
        <div class="col-md-6">
            <x-manager.field name="catalog_display" label="Nombre a mostrar" :value="$category?->catalog_display" maxlength="255" />
        </div>
        <div class="col-md-6">
            <x-manager.field name="catalog_description" label="Descripción" :value="$category?->catalog_description" maxlength="255" />
        </div>
    </div>

    <div class="d-flex gap-3">
        <button type="submit" class="btn btn-primary">{{ $category ? 'Guardar cambios' : 'Crear categoría' }}</button>
        <a href="{{ route('manager.categories.index') }}" class="btn btn-light">Cancelar</a>
    </div>
</form>
