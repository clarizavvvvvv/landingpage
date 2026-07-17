// script.js - JavaScript untuk halaman beranda

async function cekDataSiswa() {
    // Show loading
    document.getElementById('loading').style.display = 'block';
    document.getElementById('tableData').style.display = 'none';
    document.getElementById('statusMessage').innerHTML = '';
    
    try {
        // URL API
        const apiUrl = 'http://localhost/xi_pplg_3/api/index.php/siswa';
        
        console.log('Mengakses API:', apiUrl);
        
        const response = await fetch(apiUrl, {
            method: 'GET',
            headers: {
                'Accept': 'application/json'
            }
        });
        
        // Hide loading
        document.getElementById('loading').style.display = 'none';
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        // Cek apakah data adalah array dan tidak kosong
        if (Array.isArray(data) && data.length > 0) {
            showSuccessMessage(`✅ Berhasil mengambil ${data.length} data siswa dari database`);
            displayTable(data);
        } else if (data.message === "Tidak ada data ditemukan") {
            showWarningMessage('⚠️ Belum ada data di database. Menampilkan data default.');
            displayDefaultData();
        } else {
            showErrorMessage('⚠️ Gagal mengambil data. Menampilkan data default.');
            displayDefaultData();
        }
        
    } catch (error) {
        console.error('Error:', error);
        document.getElementById('loading').style.display = 'none';
        showErrorMessage(`⚠️ Gagal terhubung ke API (${error.message}). Menampilkan data default.`);
        displayDefaultData();
    }
}

function showSuccessMessage(message) {
    const statusDiv = document.getElementById('statusMessage');
    statusDiv.innerHTML = `<div class="status-card status-success">✅ ${message}</div>`;
}

function showErrorMessage(message) {
    const statusDiv = document.getElementById('statusMessage');
    statusDiv.innerHTML = `<div class="status-card status-error">⚠️ ${message}</div>`;
}

function showWarningMessage(message) {
    const statusDiv = document.getElementById('statusMessage');
    statusDiv.innerHTML = `<div class="status-card status-warning">⚠️ ${message}</div>`;
}

function showInfoMessage(message) {
    const statusDiv = document.getElementById('statusMessage');
    statusDiv.innerHTML = `<div class="status-card status-info">ℹ️ ${message}</div>`;
}

function displayTable(data) {
    const tableContainer = document.getElementById('tableData');
    
    let html = `
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIS / ID</th>
                    <th>Nama Lengkap</th>
                    <th>Kelas</th>
                </tr>
            </thead>
            <tbody>
    `;
    
    data.forEach((item, index) => {
        const nomor = index + 1;
        const id = item.id || item.nis || '-';
        const nama = item.nama || item.name || '-';
        const kelas = item.kelas || 'XI PPLG 3';
        
        html += `
            <tr>
                <td>${nomor}</td>
                <td>${id}</td>
                <td><strong>${nama}</strong></td>
                <td>${kelas}</td>
            </tr>
        `;
    });
    
    html += `
            </tbody>
        </table>
    `;
    
    tableContainer.innerHTML = html;
    tableContainer.style.display = 'block';
    
    // Scroll ke tabel
    setTimeout(() => {
        tableContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }, 100);
}

function displayDefaultData() {
    // Data default dari daftar nama yang diberikan
    const defaultData = [
        { id: "001", nama: "YOHAN HADI BRODJOWIRUNO", kelas: "XI PPLG 3" },
        { id: "002", nama: "ACHMAD RHOMADHON", kelas: "XI PPLG 3" },
        { id: "003", nama: "ADITYA NUR MAJID", kelas: "XI PPLG 3" },
        { id: "004", nama: "ALJANNABI BIMA WICAKSONO", kelas: "XI PPLG 3" },
        { id: "005", nama: "ATHALLAH AZZAM LABIB", kelas: "XI PPLG 3" },
        { id: "006", nama: "BARBY CLARIZA OKVINASYA", kelas: "XI PPLG 3" },
        { id: "007", nama: "CANDRA QORI'UL UMMA", kelas: "XI PPLG 3" },
        { id: "008", nama: "DURRATUL DAKA PAMUNGKAS", kelas: "XI PPLG 3" },
        { id: "009", nama: "FADLI AKBAR", kelas: "XI PPLG 3" },
        { id: "010", nama: "FERI FERDIANTO", kelas: "XI PPLG 3" },
        { id: "011", nama: "HAFIZH HISBULLAH", kelas: "XI PPLG 3" },
        { id: "012", nama: "IRMAN MAULANA SAPUTRA", kelas: "XI PPLG 3" },
        { id: "013", nama: "JOVAN LIONEL GEORGIO", kelas: "XI PPLG 3" },
        { id: "014", nama: "KHAILA FARHAN ABADAN", kelas: "XI PPLG 3" },
        { id: "015", nama: "MAULANA MIZWAR SYARIF AL-MUAFA", kelas: "XI PPLG 3" },
        { id: "016", nama: "MOCHAMAD BIMA MAULANA PUTRA", kelas: "XI PPLG 3" },
        { id: "017", nama: "MUCHAMMAD ZAYYAN AQEEL", kelas: "XI PPLG 3" },
        { id: "018", nama: "MUHAMMAD FADIL ZACKYANSYAH", kelas: "XI PPLG 3" },
        { id: "019", nama: "MUHAMMAD RIZKY ALVARO", kelas: "XI PPLG 3" },
        { id: "020", nama: "NADIA SHEIRA DEWI", kelas: "XI PPLG 3" },
        { id: "021", nama: "OKTAVIA PUTRI BUDIANSYAH", kelas: "XI PPLG 3" },
        { id: "022", nama: "RAGA FITRAH BANYU.N.", kelas: "XI PPLG 3" },
        { id: "023", nama: "RIFENSA RENATA MAULIDAH", kelas: "XI PPLG 3" },
        { id: "024", nama: "SATRIYA BUMI HARJA PURWANTO", kelas: "XI PPLG 3" },
        { id: "025", nama: "SILVIA AZZARAH PUTRI NASZWAH", kelas: "XI PPLG 3" },
        { id: "026", nama: "SYIFA NASYIRA SALSABILA", kelas: "XI PPLG 3" },
        { id: "027", nama: "TRIO ZALDIYANSYAH HERLAMBANG", kelas: "XI PPLG 3" },
        { id: "028", nama: "YUWAN REZA RAMADHAN", kelas: "XI PPLG 3" },
        { id: "029", nama: "ZIDAN ALFA PERMANA", kelas: "XI PPLG 3" }
    ];
    
    displayTable(defaultData);
    showInfoMessage(`📋 Menampilkan ${defaultData.length} data siswa XI PPLG 3 (Mode Demo)`);
}