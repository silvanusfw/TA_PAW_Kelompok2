
import Pemberitahuan from './Pemberitahuan';
import { formatRupiah, formatTanggal } from '../utils/format';

const STATUS_PESANAN = {
    menunggu_bayar: {
        label: 'Menunggu Bayar',
        jenis: 'info',
    },
    lunas: {
        label: 'Lunas',
        jenis: 'sukses',
    },
    batal: {
        label: 'Batal',
        jenis: 'error',
    },
};

export default function DetailPesanan({ pesanan }) {
    const status = STATUS_PESANAN[pesanan.status] ?? {
        label: pesanan.status,
        jenis: 'info',
    };

    return (
        <section className="form">
            <h2>Detail Pesanan</h2>

            <Pemberitahuan jenis={status.jenis}>
                Status pesanan: {status.label}
            </Pemberitahuan>

            <div>
                <p className="meta">Kode pesanan</p>
                <strong>{pesanan.kode_pesanan}</strong>
            </div>

            <hr />

            <h3>{pesanan.nama_konser}</h3>

            <p className="meta">
                {pesanan.kota} &middot;{' '}
                {formatTanggal(pesanan.tanggal_konser)}
            </p>

            <hr />

            <p>Jumlah tiket: {pesanan.jumlah} tiket</p>

            <p>
                Harga satuan: {formatRupiah(pesanan.harga_satuan)}
            </p>

            <p>Tanggal pemesanan: {pesanan.dibuat}</p>

            <hr />

            <p>Total pembayaran</p>

            <p className="harga">
                {formatRupiah(pesanan.total)}
            </p>
        </section>
    );
}
