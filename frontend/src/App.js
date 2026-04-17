import { useEffect, useState } from "react";
import KategoriaSelect from "./components/KategoriaSelect";
import TablazatReceptek from "./components/TablazatReceptek";
import ReceptReszlet from "./components/ReceptReszlet";

const API_URL = "http://127.0.0.1:8000/api";

function App() {
  const [receptek, setReceptek] = useState([]);
  const [kategoriak, setKategoriak] = useState([]);
  const [kivalasztottRecept, setKivalasztottRecept] = useState(null);
  const [kivalasztottKategoria, setKivalasztottKategoria] = useState("");
  const [hiba, setHiba] = useState("");
  const [betoltes, setBetoltes] = useState(true);

  useEffect(() => {
    adatBetoltes();
  }, []);

  const adatBetoltes = async () => {
    try {
      setBetoltes(true);
      setHiba("");

      const [receptekRes, kategoriakRes] = await Promise.all([
        fetch(`${API_URL}/receptek`),
        fetch(`${API_URL}/kategoriak`),
      ]);

      if (!receptekRes.ok || !kategoriakRes.ok) {
        throw new Error("Hiba az adatok lekérése közben.");
      }

      const receptekData = await receptekRes.json();
      const kategoriakData = await kategoriakRes.json();

      setReceptek(receptekData);
      setKategoriak(kategoriakData);
      setKivalasztottRecept(receptekData[0] || null);
    } catch (error) {
      setHiba("Nem sikerült betölteni az adatokat.");
    } finally {
      setBetoltes(false);
    }
  };

  const kategoriaraSzures = async (katId) => {
    try {
      setKivalasztottKategoria(katId);
      setHiba("");

      const url = katId
        ? `${API_URL}/receptek/kategoria/${katId}`
        : `${API_URL}/receptek`;

      const response = await fetch(url);

      if (!response.ok) {
        throw new Error("Szűrési hiba");
      }

      const data = await response.json();
      setReceptek(data);
      setKivalasztottRecept(data[0] || null);
    } catch (error) {
      setHiba("A szűrés nem sikerült.");
    }
  };

  return (
    <div className="container py-4">
      <div className="p-4 mb-4 bg-white rounded-4 shadow-sm">
        <h1 className="text-center mb-2">Receptkönyv</h1>
      </div>

      <div className="card shadow-sm border-0 rounded-4 mb-4">
        <div className="card-body">
          <div className="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-3">
            <h2 className="h4 mb-0">Receptek listája</h2>

            <KategoriaSelect
              kategoriak={kategoriak}
              value={kivalasztottKategoria}
              onChange={kategoriaraSzures}
            />
          </div>

          {betoltes && <div className="alert alert-info">Betöltés...</div>}
          {hiba && <div className="alert alert-danger">{hiba}</div>}

          {!betoltes && !hiba && (
            <TablazatReceptek
              receptek={receptek}
              kivalasztottRecept={kivalasztottRecept}
              onSelect={setKivalasztottRecept}
            />
          )}
        </div>
      </div>

      <ReceptReszlet recept={kivalasztottRecept} />
    </div>
  );
}

export default App;