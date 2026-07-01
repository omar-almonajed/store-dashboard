@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">قائمة المنتجات</h2>

    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">إضافة منتج جديد</a>

    <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
            <thead class="table-light">
                <tr>
                    <th>الاسم</th>
                    <th style="max-width: 250px;">الوصف</th>
                    <th>السعر</th>
                    <th>التصنيف</th>
                    <th>الصورة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td class="align-middle">{{ $product->name }}</td>

                    {{-- وصف المنتج مع الاقتصاص وعرض كامل الوصف عند المرور --}}
                    <td class="align-middle text-truncate" style="max-width: 250px;" title="{{ $product->description ?: 'لا يوجد وصف' }}">
                        {{ Str::limit($product->description, 50, '...') ?: '-' }}
                    </td>

                    <td class="align-middle">{{ number_format($product->price, 2) }} ل.س</td>

                    <td class="align-middle">{{ optional($product->category)->name ?? 'غير مصنف' }}</td>

                    {{-- صورة المنتج بحجم موحد، مع نص بديل --}}
                    <td class="align-middle">
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" alt="صورة {{ $product->name }}" width="60" height="60" class="img-thumbnail object-fit-cover">
                        @else
                            -
                        @endif
                    </td>

                    <td class="align-middle">
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning me-1">تعديل</a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">لا توجد منتجات لعرضها.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection




