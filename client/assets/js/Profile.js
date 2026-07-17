document.addEventListener('DOMContentLoaded', function() {
    const apiBaseUrl = 'http://localhost/landingpage/api/profile';

    // Tampilkan data absensi
    function loadAbsenData() {
        fetch(apiBaseUrl, {})
            .then(res => res.json())
            .then(data => {
                const tableBody = document.querySelector('#opoWae');
                tableBody.innerHTML = '';
                data.forEach((teman) => {
                  const row = document.createElement('div');
                  row.innerHTML = `
                            <div class="member">
                              <img src="${gambarNyaRek(teman.image)}">
                              <h3>${teman.nama}</h3><p>Absen: ${teman.no_absen}</p>
                            </div>
                        `;
                  tableBody.appendChild(row);
                });
            })
            .catch(err => {
                console.error('Error:', err);
                alert('Gagal memuat data absensi');
            });
    }

    function gambarNyaRek(url) {
        if (url === null || url === Boolean || url === Number) {
            return "https://upload.wikimedia.org/wikipedia/commons/thumb/b/bc/Unknown_person.jpg/500px-Unknown_person.jpg";
        } else {
            if (URL.canParse(url)) {
                return url;
            } else {
                return "client/assets/images/"+url;
            }
        }
    }

    // Inisialisasi
    if (document.getElementById('opoWae')) {
        loadAbsenData();
    }
});
        

// document.addEventListener('DOMContentLoaded', function () {
//   const API_URL = 'http://localhost/landingpage/api/profile';

//   // Load data kelas untuk tabel
//   if (document.getElementById('nampilTeam')) {
//     loadKelasData();
//   }

//   // Fungsi untuk memuat data kelas
//   async function loadKelasData() {
//     try {
//       const response = await fetch(API_URL);
//       if (!response.ok) throw new Error('Network response was not ok');

//       const data = await response.json();
//       renderKelasTable(data);
//     } catch (error) {
//       console.error('Error:', error);
//       Swal.fire({
//         icon: 'error',
//         title: 'Error',
//         text: 'Gagal memuat data kelas',
//       });
//     }
//   }

//   // Fungsi untuk menampilkan data dalam tabel
//   function renderKelasTable(data) {
//     const tableBody = document.querySelector('#nampilTeam');
//     tableBody.innerHTML = '';

//     data.forEach((teman) => {
//       const row = document.createElement('div');
//       row.className = 'member';
//       row.innerHTML = `
//                 <div class="member">
//                   <img src="${isUrlValid(teman.image)}">
//                   <h3>${teman.nama}</h3><p>Absen: ${teman.no_absen}</p>
//                 </div>
//             `;
//       tableBody.appendChild(row);
//     });
//   }

//   function isUrlValid(url) {
//     if (url === null) {
//       return "https://randomuser.me/api/portraits/women/1.jpg";
//     } else {
//       if (URL.canParse(url)) {
//         return url;
//       } else {
//         return "client/assets/images/"+url;
//       }
//     }
//   }
// });
