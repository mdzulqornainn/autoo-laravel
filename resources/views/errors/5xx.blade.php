@extends('errors.layout')

@section('kode', $exception->getStatusCode())
@section('judul', 'Terjadi gangguan pada server')
@section('pesan', 'Maaf, ada kesalahan di sisi kami. Silakan coba beberapa saat lagi.')
