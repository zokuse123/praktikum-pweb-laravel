<!DOCTYPE html>
<html>
<head>
<title>Data Matkul</title>

<style>
body{
font-family: Arial;
background:#f4f6f9;
padding:40px;
}

table{
border-collapse: collapse;
width: 600px;
background:white;
}

th,td{
border:1px solid #ddd;
padding:10px;
text-align:left;
}

th{
background:#2c7be5;
color:white;
}

h1{
margin-bottom:20px;
}
</style>

</head>
<body>

<h1>Daftar Mata Kuliah</h1>

<table>
<thead>
<tr>
<th>Kode</th>
<th>Nama</th>
<th>Jurusan</th>
</tr>
</thead>

<tbody>

@forelse($matkul as $mk)
<tr>
<td>{{ $mk->kode }}</td>
<td>{{ $mk->nama }}</td>
<td>{{ $mk->jurusan }}</td>
</tr>
@empty
<tr>
<td colspan="3">Belum ada data</td>
</tr>
@endforelse

</tbody>
</table>

</body>
</html>