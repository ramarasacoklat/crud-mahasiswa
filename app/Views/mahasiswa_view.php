<!DOCTYPE html>
<html>
<head>
    <title>CRUD AJAX Mahasiswa</title>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<h2>Data Mahasiswa</h2>

<input type="text" id="nim" placeholder="NIM">
<input type="text" id="nama" placeholder="Nama">
<input type="text" id="jurusan" placeholder="Jurusan">

<button id="btnSimpan">Simpan</button>

<br><br>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
        </tr>
    </thead>

    <tbody id="hasil"></tbody>
</table>

<script>

function tampilData()
{
    $.ajax({
        url:'/mahasiswa/getData',
        type:'GET',
        dataType:'json',

        success:function(data)
        {
            let html = '';

            data.forEach(function(row){

                html += `
                <tr>
                    <td>${row.nim}</td>
                    <td>${row.nama}</td>
                    <td>${row.jurusan}</td>
                </tr>
                `;
            });

            $('#hasil').html(html);
        }
    });
}

$('#btnSimpan').click(function(){

    $.ajax({
        url:'/mahasiswa/simpan',
        type:'POST',

        data:{
            nim:$('#nim').val(),
            nama:$('#nama').val(),
            jurusan:$('#jurusan').val()
        },

        success:function(){

            tampilData();

            alert('Data berhasil disimpan');
        }
    });
});

$(document).ready(function(){

    tampilData();

});

</script>

</body>
</html>