import SorRecept from "./SorRecept";

function TablazatReceptek({ receptek, kivalasztottRecept, onSelect }) {
  if (receptek.length === 0) {
    return <div className="alert alert-warning mb-0">Nincs megjeleníthető recept.</div>;
  }

  return (
    <div className="table-responsive">
      <table className="table table-hover align-middle mb-0">
        <thead className="table-light">
          <tr>
            <th>Recept neve</th>
            <th>Kategória</th>
          </tr>
        </thead>
        <tbody>
          {receptek.map((recept) => (
            <SorRecept
              key={recept.id}
              recept={recept}
              aktiv={kivalasztottRecept?.id === recept.id}
              onSelect={onSelect}
            />
          ))}
        </tbody>
      </table>
    </div>
  );
}

export default TablazatReceptek;