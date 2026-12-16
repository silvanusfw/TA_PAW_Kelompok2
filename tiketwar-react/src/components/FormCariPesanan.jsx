export default function FormCariPesanan({
    kodePesanan,
    onUbah,
    onCari,
    memuat,
    error,
}) {
    return (
        <form
            className="form form-cari-pesanan"
            onSubmit={onCari}
            noValidate
        >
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
                    aria-describedby="bantuan-kode"
                />

                <small id="bantuan-kode" className="meta bantuan-kode">
                    Kode pesanan terdiri dari 16 karakter huruf dan angka.
                </small>

                {error && (
                    <small className="salah">{error}</small>
                )}
            </label>

            <button
                type="submit"
                className="tombol"
                disabled={memuat}
            >
                {memuat ? 'Mencari...' : 'Cari Pesanan'}
            </button>
        </form>
    );
}