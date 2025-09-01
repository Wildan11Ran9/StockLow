{{-- resources/views/categories/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title mb-0">
                    <i class="bi bi-tags me-2"></i>
                    Kategori Barang
                </h1>
                <p class="mb-0">Kelola kategori untuk pengelompokan barang</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('categories.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i>
                    Tambah Kategori
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            @if($categories->count() > 0)
                <div class="row g-4">
                    @foreach($categories as $category)
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="card-title mb-0">{{ $category->name }}</h5>
                                    <span class="badge bg-primary">{{ $category->items_count }} items</span>
                                </div>
                                <p class="text-muted">{{ $category->description ?: 'Tidak ada deskripsi' }}</p>
                                <div class="btn-group btn-group-sm w-100">
                                    <a href="{{ route('categories.show', $category) }}" class="btn btn-outline-info">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-outline-warning">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <button onclick="confirmDelete({{ $category->id }}, '{{ $category->name }}')" 
                                            class="btn btn-outline-danger">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <form id="delete-form-{{ $category->id }}" 
                              action="{{ route('categories.destroy', $category) }}" 
                              method="POST" class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                    @endforeach
                </div>
                
                <div class="mt-4">
                    {{ $categories->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-tags fs-1 text-muted"></i>
                    <h5 class="mt-3 text-muted">Belum ada kategori</h5>
                    <p class="text-muted">
                        <a href="{{ route('categories.create') }}" class="btn btn-primary">
                            Tambah Kategori Pertama
                        </a>
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection