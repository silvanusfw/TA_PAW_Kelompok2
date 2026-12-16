
import { useState } from 'react';
import { Link } from 'react-router';
import FormCariPesanan from '../components/FormCariPesanan';
import DetailPesanan from '../components/DetailPesanan';
import Pemberitahuan from '../components/Pemberitahuan';
import { cariRiwayatPesanan } from '../services/api';

export default function RiwayatPesanan() {
    const [kodePesanan, setKodePesanan] = useState('');
    const [pesanan, setPesanan] = useState(null);
    const [memuat, setMemuat] = useState(false);
    const [error, setError] = useState('');
    const [errorInput, setErrorInput] = useState('');

    function ubah(kode) {
        setKodePesanan(kode);
        setErrorInput('');
        setError('');
        setPesanan(null);
    }

    async function cari(e) {
        e.preventDefault();

        if (memuat) return;

        setError('');
        setErrorInput('');
        setPesanan(null);

        const kode = kodePesanan.trim();

        // Validasi input pada frontend.
        if (!kode) {
            setErrorInput('Kode pesanan wajib diisi.');
            return;
        }

        if (!/^[A-Za-z0-9]{16}$/.test(kode)) {
            setErrorInput(
                'Kode pesanan harus terdiri dari 16 karakter huruf dan angka.'
            );
            return;
        }

        setMemuat(true);

        try {
            const hasil = await cariRiwayatPesanan(kode);
            setPesanan(hasil);
        } catch (err) {
            if (err.status === 404) {
                setError('Pesanan tidak ditemukan.');
            } else if (err.status === 422) {
                setErrorInput('Format kode pesanan tidak valid.');
            } else if (err.status === 429) {
                setError(
                    'Terlalu banyak percobaan. Silakan coba lagi beberapa saat.'
                );
            } else {
                setError('Terjadi kesalahan. Silakan coba kembali.');
            }
        } finally {
            setMemuat(false);
        }
    }

    return (
        <section>
            <Link to="/">&larr; Kembali ke daftar konser</Link>

            <h1>Riwayat Pesanan</h1>

            <p className="meta">
                Masukkan kode pesanan untuk melihat detail
                dan status pemesanan tiket Anda.
            </p>

            <FormCariPesanan
                kodePesanan={kodePesanan}
                onUbah={ubah}
                onCari={cari}
                memuat={memuat}
                error={errorInput}
            />

            {memuat && (
                <Pemberitahuan>
                    Sedang mencari pesanan...
                </Pemberitahuan>
            )}

            {error && (
                <Pemberitahuan jenis="error">
                    {error}
                </Pemberitahuan>
            )}

            {pesanan && (
                <DetailPesanan pesanan={pesanan} />
            )}
        </section>
    );
}
