import { formatRupiah, formatTanggal } from '../utils/format';

const STATUS_PESANAN = {
    menunggu_bayar: {
        label: 'Menunggu Bayar',
        jenis: 'menunggu',
    },
    lunas: {
        label: 'Lunas',
        jenis: 'lunas',
    },
    batal: {
        label: 'Batal',
        jenis: 'batal',
    },
};

export default function DetailPesanan({ pesanan }) {
    const status = STATUS_PESANAN[pesanan.status] ?? {
        label: pesanan.status,
        jenis: 'default',
    };

    return (
        <section className="detail-pesanan">
            <h2>Detail Pesanan</h2>

            {/* Kode dan status pesanan */}
            <div className="dp-header">
                <div>
                    <p className="dp-label">Kode Pesanan</p>
                    <strong className="dp-kode">
                        {pesanan.kode_pesanan}
                    </strong>
                </div>

                <span
                    className={`dp-status dp-status--${status.jenis}`}
                >
                    {status.label}
                </span>
            </div>

            {/* Alasan pembatalan */}
            {pesanan.status === 'batal' &&
                pesanan.alasan_pembatalan && (
                    <div className="dp-pembatalan">
                        <strong>Alasan pembatalan</strong>
                        <p>{pesanan.alasan_pembatalan}</p>
                    </div>
                )}

            <hr />

            {/* Informasi konser */}
            <div className="dp-konser">
                {pesanan.poster_url ? (
                    <img
                        className="dp-poster"
                        src={pesanan.poster_url}
                        alt={`Poster ${pesanan.nama_konser}`}
                    />
                ) : (
                    <div className="dp-poster dp-placeholder">
                        Poster konser
                    </div>
                )}

                <div className="dp-konser-info">
                    <h3>{pesanan.nama_konser}</h3>

                    <div className="dp-meta">
                        <svg viewBox="0 0 24 24">
                            <path d="M9 18V5l12-2v13" />
                            <ellipse cx="6" cy="18" rx="3" ry="2" />
                            <ellipse cx="18" cy="16" rx="3" ry="2" />
                        </svg>

                        <span>{pesanan.genre ?? '-'}</span>
                    </div>

                    <div className="dp-meta">
                        <svg viewBox="0 0 24 24">
                            <rect
                                x="3" y="5"
                                width="18" height="16" rx="2"
                            />
                            <path d="M16 3v4M8 3v4M3 10h18" />
                        </svg>

                        <span>
                            {formatTanggal(pesanan.tanggal_konser)}
                        </span>
                    </div>

                    <div className="dp-meta">
                        <svg viewBox="0 0 24 24">
                            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" />
                            <circle cx="12" cy="10" r="2.5" />
                        </svg>

                        <div>
                            <span>{pesanan.venue ?? '-'}</span>
                            <p className="dp-kota">
                                {pesanan.kota}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <hr />

            {/* Informasi pemesanan */}
            <div className="dp-bagian">
                <h3>Informasi Pemesanan</h3>

                <div className="dp-baris">
                    <span>Tanggal pemesanan</span>
                    <span>{pesanan.dibuat ?? '-'}</span>
                </div>
            </div>

            <hr />

            {/* Rincian pembayaran */}
            <div className="dp-bagian">
                <h3>Rincian Pembayaran</h3>

                <div className="dp-baris">
                    <span>Jumlah tiket</span>
                    <span>{pesanan.jumlah} tiket</span>
                </div>

                <div className="dp-baris">
                    <span>Harga satuan</span>
                    <span>
                        {formatRupiah(pesanan.harga_satuan)}
                    </span>
                </div>
            </div>

            <hr />

            {/* Total pembayaran */}
            <div className="dp-total">
                <strong>Total pembayaran</strong>
                <strong>
                    {formatRupiah(pesanan.total)}
                </strong>
            </div>
        </section>
    );
}
