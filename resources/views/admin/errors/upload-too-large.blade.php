@extends('admin.layouts.auth')
@section('title', 'الملف كبير جدًا')
@section('heading', 'الملف كبير جدًا')

@section('content')
    <div class="text-center">
        <p class="h5 mb-3"><i class="bi bi-file-earmark-x text-danger me-1"></i> لم يُحفظ الملف</p>
        <p class="mb-4">{{ \App\Support\UploadLimit::tooLargeMessage() }}</p>
        <a class="btn btn-primary" href="{{ $back }}"><i class="bi bi-arrow-right me-1"></i> العودة إلى النموذج</a>
    </div>
@endsection
