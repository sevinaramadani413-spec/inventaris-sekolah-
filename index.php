<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inventaris Barang Sekolah</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f1f5f9;
}

header{
    background:#16a34a;
    color:white;
    padding:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    font-size:24px;
    font-weight:700;
}

.container{
    width:90%;
    max-width:1200px;
    margin:30px auto;
}

.dashboard{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:20px;
}

.box{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.box h2{
    color:#16a34a;
    font-size:30px;
}

.card{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
    margin-bottom:20px;
}

.title{
    font-size:22px;
    font-weight:700;
    margin-bottom:20px;
}

.form-group{
    margin-bottom:15px;
}

.form-group label{
    display:block;
    margin-bottom:5px;
    font-weight:600;
}

.form-group input,
.form-group select{
    width:100%;
    padding:12px;
    border:1px solid #cbd5e1;
    border-radius:10px;
}

.btn{
    background:#16a34a;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:10px;
    cursor:pointer;
}

.btn:hover{
    background:#15803d;
}

.edit{
    background:#f59e0b;
    color:white;
    border:none;
    padding:8px 12px;
    border-radius:8px;
    cursor:pointer;
    margin-right:5px;
}

.hapus{
    background:#dc2626;
    color:white;
    border:none;
    padding:8px 12px;
    border-radius:8px;
    cursor:pointer;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table th{
    background:#16a34a;
    color:white;
    padding:12px;
}

table td{
    padding:12px;
    border-bottom:1px solid #ddd;
}

.search{
    margin-bottom:15px;
}

.search input{
    width:100%;
    padding:12px;
    border:1px solid #cbd5e1;
    border-radius:10px;
}

img{
    border-radius:8px;
}

</style>
</head>

<body>

<header>
    <div class="logo">🏫 Inventaris Barang Sekolah</div>
    <div>Admin</div>
</header>

<div class="container">

<div class="dashboard">

    <div class="box">
        <p>Total Barang</p>
        <h2 id="totalBarang">0</h2>
    </div>

    <div class="box">
        <p>Status</p>
        <h2>Aktif</h2>
    </div>

    <div class="box">
        <p>Sistem</p>
        <h2>Online</h2>
    </div>

</div>

<div class="card">

    <div class="title">Tambah Barang</div>

    <div class="form-group">
        <label>Nama Barang</label>
        <input type="text" id="namaBarang">
    </div>

    <div class="form-group">
        <label>Kode Barang</label>
        <input type="text" id="kodeBarang">
    </div>

    <div class="form-group">
        <label>Ruangan</label>
        <input type="text" id="ruangan">
    </div>

    <div class="form-group">
        <label>Jumlah</label>
        <input type="number" id="jumlah">
    </div>

    <div class="form-group">
        <label>Kondisi</label>
        <select id="kondisi">
            <option>Baik</option>
            <option>Rusak Ringan</option>
            <option>Rusak Berat</option>
        </select>
    </div>

    <div class="form-group">
        <label>Foto Barang</label>
        <input type="file" id="gambar">
    </div>

    <button class="btn" onclick="tambahBarang()">Simpan Barang</button>

</div>

<div class="card">

    <div class="title">Data Inventaris</div>

    <div class="search">
        <input type="text" id="cari" placeholder="Cari Barang..." onkeyup="cariBarang()">
    </div>

    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Barang</th>
                <th>Kode</th>
                <th>Ruangan</th>
                <th>Jumlah</th>
                <th>Kondisi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody id="dataBarang"></tbody>

    </table>

</div>

</div>

<script>

let barang = [];
let editIndex = -1;

function tambahBarang(){

    let namaBarang = document.getElementById("namaBarang").value;
    let kodeBarang = document.getElementById("kodeBarang").value;
    let ruangan = document.getElementById("ruangan").value;
    let jumlah = document.getElementById("jumlah").value;
    let kondisi = document.getElementById("kondisi").value;

    if(namaBarang=="" || kodeBarang=="" || ruangan=="" || jumlah==""){
        alert("Semua data wajib diisi!");
        return;
    }

    let gambar = "";

    let file = document.getElementById("gambar").files[0];

    if(file){
        gambar = URL.createObjectURL(file);
    }

    if(editIndex == -1){

        barang.push({
            namaBarang,
            kodeBarang,
            ruangan,
            jumlah,
            kondisi,
            gambar
        });

        alert("Data berhasil ditambahkan");

    }else{

        barang[editIndex] = {
            namaBarang,
            kodeBarang,
            ruangan,
            jumlah,
            kondisi,
            gambar
        };

        editIndex = -1;

        alert("Data berhasil diperbarui");
    }

    tampilData();
    resetForm();
}

function tampilData(){

    let tampil = "";

    barang.forEach((item,index)=>{

        tampil += `
        <tr>
            <td>${index+1}</td>
            <td><img src="${item.gambar}" width="60"></td>
            <td>${item.namaBarang}</td>
            <td>${item.kodeBarang}</td>
            <td>${item.ruangan}</td>
            <td>${item.jumlah}</td>
            <td>${item.kondisi}</td>
            <td>
                <button class="edit" onclick="editData(${index})">Edit</button>
                <button class="hapus" onclick="hapusData(${index})">Hapus</button>
            </td>
        </tr>
        `;
    });

    document.getElementById("dataBarang").innerHTML = tampil;
    document.getElementById("totalBarang").innerHTML = barang.length;

    localStorage.setItem("inventaris", JSON.stringify(barang));
}

function hapusData(index){

    if(confirm("Yakin ingin menghapus data?")){

        barang.splice(index,1);

        tampilData();
    }
}

function editData(index){

    let data = barang[index];

    document.getElementById("namaBarang").value = data.namaBarang;
    document.getElementById("kodeBarang").value = data.kodeBarang;
    document.getElementById("ruangan").value = data.ruangan;
    document.getElementById("jumlah").value = data.jumlah;
    document.getElementById("kondisi").value = data.kondisi;

    editIndex = index;
}

function cariBarang(){

    let input = document.getElementById("cari").value.toLowerCase();

    let rows = document.querySelectorAll("#dataBarang tr");

    rows.forEach(row=>{

        let nama = row.cells[2].innerText.toLowerCase();

        if(nama.includes(input)){
            row.style.display="";
        }else{
            row.style.display="none";
        }

    });
}

function resetForm(){

    document.getElementById("namaBarang").value="";
    document.getElementById("kodeBarang").value="";
    document.getElementById("ruangan").value="";
    document.getElementById("jumlah").value="";
    document.getElementById("gambar").value="";
}

window.onload = function(){

    let data = localStorage.getItem("inventaris");

    if(data){

        barang = JSON.parse(data);

        tampilData();
    }
}

</script>

</body>
</html>