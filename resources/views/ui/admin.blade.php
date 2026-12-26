@extends('ui.layout')
@php use App\Support\SpendWisePreview as P; @endphp
@section('title','Administrasi')
@section('content')
@if($page==='admin')
<div class="page-heading"><div><div class="eyebrow">ADMINISTRASI</div><h1>Ringkasan sistem</h1><p>Statistik agregat dari data demo.</p></div></div>
<div class="three-grid">
@foreach(['User'=>1,'Transaksi'=>count($data['transactions']),'Kategori'=>count($categories)] as $label=>$value)
<section class="card"><div class="muted">{{ $label }}</div><div class="metric-number">{{ $value }}</div></section>@endforeach</div>
<div class="two-grid"><section class="card"><h2>Kelola kategori</h2><p>Tambah dan ubah kategori bersama.</p><a class="button" href="{{ P::url('admin-categories') }}">Buka kategori →</a></section>
<section class="card"><h2>Statistik sistem</h2><p>Lihat total dan aktivitas sistem.</p><a class="button" href="{{ P::url('admin-analytics') }}">Buka statistik →</a></section></div>
@elseif($page==='admin-users')
<div class="page-heading"><div><h1>User</h1><p>Daftar akun demo. Transaksi pribadi tidak ditampilkan.</p></div></div>
<section class="card"><div class="transaction-row"><div><strong>{{ $data['name'] }}</strong><small>{{ $data['email'] }}</small></div><span class="status">User</span></div></section>
@elseif($page==='admin-analytics')
<div class="page-heading"><div><h1>Statistik sistem</h1><p>Angka agregat dari data demo.</p></div></div>
<div class="two-grid">@foreach(['Total pemasukan'=>'income','Total pengeluaran'=>'expense'] as $label=>$key)
<section class="card"><div class="muted">{{ $label }}</div><div class="card-number">Rp{{ number_format(collect($data['transactions'])->where('type',$key)->sum('amount'),0,',','.') }}</div></section>@endforeach</div>
<section class="card"><h2>Kategori paling sering dipakai</h2>
@php $counts = collect($data['transactions'])->countBy('category')->sortDesc(); @endphp
@forelse($counts as $cid=>$count)<div class="transaction-row"><strong>{{ $categories[$cid]['name'] }}</strong><span>{{ $count }} transaksi</span></div>@empty<p>Belum ada aktivitas.</p>@endforelse</section>
<section class="card"><h2>Aktivitas harian</h2><div class="details-list"><div><dt>User baru hari ini</dt><dd>1</dd></div>
@foreach(collect($data['transactions'])->countBy('date')->sortKeysDesc()->take(7) as $date=>$count)
<div><dt>Transaksi · {{ $date }}</dt><dd>{{ $count }}</dd></div>
@endforeach</div></section>
@else
<div class="page-heading"><div><h1>Kategori</h1><p>Kategori global untuk pemasukan dan pengeluaran.</p></div></div>
<section class="card"><h2>Tambah kategori</h2><form class="stack" method="post" action="{{ route('preview.action','category-save') }}">@csrf
<label>Nama<input name="name" required maxlength="60"></label>
<label>Jenis<select name="type"><option value="expense">Pengeluaran</option><option value="income">Pemasukan</option></select></label>
<label class="check-label"><input type="checkbox" name="fixed" value="1"> Pengeluaran tetap</label>
<button class="button primary">Tambah kategori</button></form></section>
<section class="card"><h2>Daftar kategori</h2>
@foreach($categories as $id=>$c)
<details class="category-edit"><summary>{{ $c['name'] }} <span class="muted">· {{ $c['type']==='expense'?'Pengeluaran':'Pemasukan' }}{{ $c['fixed']?' · Tetap':'' }}</span></summary>
<form class="stack" method="post" action="{{ route('preview.action','category-save') }}">@csrf
<input type="hidden" name="id" value="{{ $id }}"><input type="hidden" name="type" value="{{ $c['type'] }}">
<label>Nama<input name="name" required value="{{ $c['name'] }}"></label>
@if($c['type']==='expense')<label class="check-label"><input type="checkbox" name="fixed" value="1" @checked($c['fixed'])> Pengeluaran tetap</label>@endif
<button class="button">Simpan kategori</button></form>
<details class="confirm"><summary>Hapus kategori</summary><form method="post" action="{{ route('preview.action','category-delete') }}">@csrf<input type="hidden" name="id" value="{{ $id }}"><button class="button danger">Ya, hapus</button></form></details>
</details>
@endforeach</section>
@endif
@endsection
