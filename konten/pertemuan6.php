<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../asets/style6.css">
</head>
<body>
    
    <div class="container">
        <h1>Data Mahasiswa</h1>
        <p class="deskripsi">Silahkan Isi Data Pelengkap Diri Untuk Mahasiswa</p>
        
        <form action="0" method="post">
            <div class="form-group">   
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" placeholder="Masukkan Nama Lengkap" requires>
            </div>
            <div class="form-group">
                <label for="nim">NIM</label>
                <input type="text" id="nim" name="nim" placeholder="Masukkan NIM" required>
            </div>
            <<form action="0" method="post">
            <div class="form-group">   
                <label for="nama">Email</label>
                <input type="text" id="nama" placeholder="Masukkan Email" requires>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan Password" required>
            </div>
            <div class="form-group">
                <label for="tanggal">Tanggal Lahir</label>
                <input type="date" id="tanggal" name="tanggal" required>
            </div>
             <form action="0" method="post">  
                <div class="form-group">       
                <label for="jurusan">Jurusan</label>         
                <select id="jurusan" name="jurusan" required>           
                    <option value="">Pilih jurusan</option>           
                    <option value="Teknik Informatika">Teknik Informatika</option>           
                    <option value="Sistem Informasi">Sistem Informasi</option>           
                    <option value="Teknik Komputer">Teknik Komputer</option>           
                    <option value="Manajemen Informatika">Manajemen Informatika</option>         
                </select>       
            </div> 
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <div class="pilihan">
                    <input type="radio" id="laki" name="jenis_kelamin" value="Laki-laki"required>
                    <label for="laki">Laki-laki</label>
                </div>
            </div>
              <label>Jenis Kelamin</label>
                <div class="pilihan">
                    <input type="radio" id="perempuan" name="jenis_kelamin" value="Perempuan"required>
                    <label for="perempuan">Perempuan</label>    
            </div>       
        </div>        
        <div class="form-group">         
            <label>Minat Belajar</label>          
            <div class="pilihan">           
                <input type="checkbox" id="HTML" name="minat" value="HTML">           
                <label for="html">HTML</label>        
             </div>         
              <div class="pilihan">           
                <input type="checkbox" id="css" name="minat" value="CSS">           
                 <label for="css">CSS</label>         
                </div>          
                <div class="pilihan">           
                    <input type="checkbox" id="javascript" name="minat" value="JavaScript">           
                    <label for="javascript">JavaScript</label>         
                </div>       
            </div>        
            <div class="form-group">         
                <label for="alamat">Alamat</label>         
                <textarea id="alamat" name="alamat" rows="4" placeholder="Masukkan Alamat lengkap"required>
            </textarea>       
        </div>        
        <div class="form-group"> 
            <button type="submit">Kirim Data</button> 
            <button type="reset" class="reset">Reset</button> 
</div> 
</form>
</body>
</html>