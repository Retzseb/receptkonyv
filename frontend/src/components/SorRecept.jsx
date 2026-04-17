function SorRecept({ recept, aktiv, onSelect }) {
  return (
    <tr
      onClick={() => onSelect(recept)}
      className={aktiv ? "table-primary kattinthato" : "kattinthato"}
      style={{ cursor: "pointer" }}
    >
      <td>{recept.nev}</td>
      <td>{recept.kategoria_nev || recept.kategoria?.nev}</td>
    </tr>
  );
}

export default SorRecept;