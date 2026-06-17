@extends('admin.layouts.admin')

@section('title', 'Dosyalar')
@section('page-title', 'Dosya Yönetimi')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Filtre Kartı -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-funnel me-2"></i>Filtreleme
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Tarih Aralığı</label>
                        <div class="input-group">
                            <input type="date" class="form-control" placeholder="Başlangıç">
                            <span class="input-group-text">-</span>
                            <input type="date" class="form-control" placeholder="Bitiş">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Durum</label>
                        <select class="form-select">
                            <option value="">Tümü</option>
                            <option value="devam">Devam Ediyor</option>
                            <option value="tamamlandi">Tamamlandı</option>
                            <option value="gecikti">Geciken</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Müşteri</label>
                        <select class="form-select">
                            <option value="">Tümü</option>
                            <option value="abc">ABC Holding</option>
                            <option value="xyz">XYZ A.Ş.</option>
                            <option value="global">GlobaLink</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Dosya ID</label>
                        <input type="text" class="form-control" placeholder="Örn: 10528">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button class="btn btn-primary me-2">
                            <i class="bi bi-search me-1"></i>Filtrele
                        </button>
                        <button class="btn btn-secondary">
                            <i class="bi bi-arrow-repeat me-1"></i>Temizle
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dosya Listesi Kartı -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="bi bi-files me-2"></i>Dosya Listesi
                </h5>
                <div>
                    <a href="{{ route('admin.files.create') }}" class="btn btn-success btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>Yeni Dosya Yükle
                    </a>
                    <button class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-download me-1"></i>Excel
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Dosya ID</th>
                                <th>Başlık</th>
                                <th>Müşteri</th>
                                <th>Atanan Çevirmen</th>
                                <th>Teslim Tarihi</th>
                                <th>Tutar</th>
                                <th>Durum</th>
                                <th>İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($files ?? [] as $file)
                            <tr>
                                <td><strong>#{{ $file->id ?? '10528' }}</strong></td>
                                <td>{{ $file->title ?? 'Proje Teklifi' }}</td>
                                <td>{{ $file->customer ?? 'ABC Holding' }}</td>
                                <td>{{ $file->translator ?? 'Mehmet Aksoy' }}</td>
                                <td>{{ $file->due_date ?? '03 Mayıs 2024' }}</td>
                                <td>₺{{ number_format($file->amount ?? 6200, 2) }}</td>
                                <td>
                                    @php
                                        $status = $file->status ?? 'devam';
                                        $badgeClass = match($status) {
                                            'tamamlandi' => 'bg-success',
                                            'devam' => 'bg-primary',
                                            'gecikti' => 'bg-danger',
                                            default => 'bg-secondary'
                                        };
                                        $statusText = match($status) {
                                            'tamamlandi' => 'Tamamlandı',
                                            'devam' => 'Devam Ediyor',
                                            'gecikti' => 'Geciken',
                                            default => 'Bilinmiyor'
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $statusText }}</span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="#" class="btn btn-info" title="Görüntüle">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="#" class="btn btn-warning" title="Düzenle">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="#" class="btn btn-success" title="İndir">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <!-- Örnek veriler -->
                            <tr>
                                <td><strong>#10528</strong></td>
                                <td>Proje Teklifi</td>
                                <td>ABC Holding</td>
                                <td>Mehmet Aksoy</td>
                                <td>03 Mayıs 2024</td>
                                <td>₺6,200.00</td>
                                <td><span class="badge bg-primary">Devam Ediyor</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="#" class="btn btn-info"><i class="bi bi-eye"></i></a>
                                        <a href="#" class="btn btn-warning"><i class="bi bi-pencil"></i></a>
                                        <a href="#" class="btn btn-success"><i class="bi bi-download"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>#10519</strong></td>
                                <td>İnsan Kaynakları Politikaları</td>
                                <td>XYZ A.Ş.</td>
                                <td>Ayşe Demir</td>
                                <td>30 Nisan 2024</td>
                                <td>₺4,800.00</td>
                                <td><span class="badge bg-success">Tamamlandı</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="#" class="btn btn-info"><i class="bi bi-eye"></i></a>
                                        <a href="#" class="btn btn-warning"><i class="bi bi-pencil"></i></a>
                                        <a href="#" class="btn btn-success"><i class="bi bi-download"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>#10512</strong></td>
                                <td>Kullanım Kılavuzu</td>
                                <td>GlobaLink</td>
                                <td>John Miller</td>
                                <td>28 Nisan 2024</td>
                                <td>₺5,500.00</td>
                                <td><span class="badge bg-success">Tamamlandı</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="#" class="btn btn-info"><i class="bi bi-eye"></i></a>
                                        <a href="#" class="btn btn-warning"><i class="bi bi-pencil"></i></a>
                                        <a href="#" class="btn btn-success"><i class="bi bi-download"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>#10498</strong></td>
                                <td>Web Sitesi Çevirisi</td>
                                <td>Yıldız Elektronik</td>
                                <td>Sofia Garcia</td>
                                <td>27 Nisan 2024</td>
                                <td>₺7,200.00</td>
                                <td><span class="badge bg-success">Tamamlandı</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="#" class="btn btn-info"><i class="bi bi-eye"></i></a>
                                        <a href="#" class="btn btn-warning"><i class="bi bi-pencil"></i></a>
                                        <a href="#" class="btn btn-success"><i class="bi bi-download"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>#10485</strong></td>
                                <td>Hukuki Doküman</td>
                                <td>BETA Grup</td>
                                <td>Ahmet Yılmaz</td>
                                <td>26 Nisan 2024</td>
                                <td>₺3,150.00</td>
                                <td><span class="badge bg-danger">Geciken</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="#" class="btn btn-info"><i class="bi bi-eye"></i></a>
                                        <a href="#" class="btn btn-warning"><i class="bi bi-pencil"></i></a>
                                        <a href="#" class="btn btn-success"><i class="bi bi-download"></i></a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Sayfalama -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        1–5 / 236 kayıt gösteriliyor
                    </div>
                    <nav>
                        <ul class="pagination pagination-sm">
                            <li class="page-item disabled">
                                <a class="page-link" href="#" tabindex="-1">Önceki</a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#">4</a></li>
                            <li class="page-item"><a class="page-link" href="#">5</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#">Sonraki</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection