# Rancangan Sistem Pengaduan Layanan Sekolah
## Peran dan hak akses
| Peran | Tugas |
|---|---|
| Pelapor | Membuat pengaduan, memantau status pengaduan miliknya |
| Petugas | Melihat semua pengaduan, mengubah status |
| Admin | Menambah/mengubah akun, melihat pengaduan |

## Flowchart (buka di mermaid.live lalu ekspor gambar)
```mermaid
flowchart TD
A([Mulai]) --> B[Login]
B --> C{Akun valid?}
C -- Tidak --> B
C -- Ya --> D[Pelapor isi pengaduan]
D --> E[Status: Baru]
E --> F[Petugas login dan memproses]
F --> G[Status: Diproses / Selesai]
G --> H[Pelapor memantau status]
H --> I([Selesai])
```
## Database
- users: id (PK), nama, username, password, role
- categories: id (PK), nama_kategori
- complaints: id (PK), nomor_pengaduan, user_id (FK users), category_id (FK categories), judul, isi, tanggal, status
- Relasi: users 1—N complaints, categories 1—N complaints

## Sketsa halaman
```
LOGIN              DASHBOARD                  FORM PENGADUAN
[Username    ]     [menu | nama | logout]     [Kategori  v]
[Password    ]     [Baru][Diproses][Selesai]  [Judul      ]
[  Masuk     ]                                [Isi        ]
                                              [   Kirim   ]
```
