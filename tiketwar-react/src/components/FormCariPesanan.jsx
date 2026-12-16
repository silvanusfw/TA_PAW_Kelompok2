
export default function FormCariPesanan({
    kodePesanan,
    onUbah,
    onCari,
    memuat,
    error,
}) {
    return (
        <form className="form" onSubmit={onCari} noValidate>
            <h2>Cari Pesanan</h2>

            <label>
                Kode pesanan
                <input
                    type="text"
                    name="kode_pesanan"
                    placeholder="Masukkan kode pesanan"
                    value={kodePesanan}
                    onChange={(e) => onUbah(e.target.value)}
                    autoComplete="off"
                    autoCapitalize="none"
                    spellCheck={false}
                    disabled={memuat}
                />

                {error && (
                    <small className="salah">{error}</small>
                )}
            </label>

            <small className="meta">
                Kode pesanan terdiri dari 16 karakter huruf dan angka.
            </small>

            <button
                type="submit"
                className="tombol"
                disabled={memuat}
            >
                {memuat ? 'Mencari...' : 'Cari pesanan'}
            </button>
        </form>
    );
}
