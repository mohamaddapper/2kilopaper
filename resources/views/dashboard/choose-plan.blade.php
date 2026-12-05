@extends('layouts.app', ['title' => 'انتخاب پلن ثبت شرکت | ۲ کیلو کاغذ'])

@section('content')
<div class="page-wrapper">
  @include('partials.subscription-plans', ['mode' => 'create'])
</div>
@endsection
