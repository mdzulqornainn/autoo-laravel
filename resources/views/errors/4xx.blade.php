@extends('errors.layout')

@section('kode', $exception->getStatusCode())
@section('judul', 'Permintaan tidak dapat diproses')
@section('pesan', 'Ada yang tidak beres dengan permintaan ini. Silakan kembali dan coba lagi.')
