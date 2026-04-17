function KategoriaSelect({ kategoriak, value, onChange }) {
  return (
    <div style={{ minWidth: "260px" }}>
      <label htmlFor="kategoria" className="form-label fw-semibold">
        Szűrés kategória szerint
      </label>

      <select
        id="kategoria"
        className="form-select"
        value={value}
        onChange={(e) => onChange(e.target.value)}
      >
        <option value="">Összes kategória</option>
        {kategoriak.map((kategoria) => (
          <option key={kategoria.id} value={kategoria.id}>
            {kategoria.nev}
          </option>
        ))}
      </select>
    </div>
  );
}

export default KategoriaSelect;