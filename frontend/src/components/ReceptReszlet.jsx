function ReceptReszlet({ recept }) {
  if (!recept) {
    return (
      <div className="card shadow-sm border-0 rounded-4">
        <div className="card-body">
          <h2 className="h4">Kiválasztott recept</h2>
          <p className="mb-0 text-muted">
            Kattints egy receptre a táblázatban.
          </p>
        </div>
      </div>
    );
  }

  const kepSrc = recept.kep_eleresi_ut ? `http://127.0.0.1:8000/storage/${recept.kep_eleresi_ut}` : "https://placehold.co/600x350?text=Recept";

  return (
    <div className="card shadow-sm border-0 rounded-4">
      <div className="card-body">
        <h2 className="h4 mb-3">Kiválasztott recept</h2>

        <div className="row g-4 align-items-start">
          <div className="col-12 col-md-5">
            <img
              src={kepSrc}
              alt={recept.nev}
              className="img-fluid rounded-4 border recept-kep"
            />
          </div>

          <div className="col-12 col-md-7">
            <h3 className="h5">{recept.nev}</h3>
            <p>
              <strong>Kategória:</strong>{" "}
              {recept.kategoria_nev || recept.kategoria?.nev}
            </p>
            {recept.datum && (
              <p>
                <strong>Dátum:</strong> {recept.datum}
              </p>
            )}
            <p className="mb-0">{recept.leiras}</p>
          </div>
        </div>
      </div>
    </div>
  );
}

export default ReceptReszlet;