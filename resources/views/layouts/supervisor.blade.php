@extends('layouts.app')

@section('homeRoute', route('supervisor.dashboard'))
@section('workspace', 'Field operations')
@section('roleLabel', 'Supervisor / Dispatcher')
@section('workspaceBackground', 'bg-slate-100')
@section('workspaceHeader', 'border-slate-800 bg-slate-950 shadow-sm')
@section('workspaceProfileAction', 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50 focus-visible:outline-emerald-400')
@section('footer', 'DASURECO operations · Supervisor workspace')
