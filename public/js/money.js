// Mirrors App\Support\Format::money using the formats the server sends.
export function formatter({ money, thousands, decimal }) {
  return (cents) => {
    const sign = cents < 0 ? '-' : '';
    const abs = Math.abs(Math.round(cents));
    let n = String(Math.floor(abs / 100)).replace(/\B(?=(\d{3})+(?!\d))/g, thousands);
    if (abs % 100) n += decimal + String(abs % 100).padStart(2, '0');
    return sign + money.replace(':n', n);
  };
}

// Whole euros split as evenly as possible; the first shares take the leftover euros.
export function split(total, parts) {
  const base = Math.floor(total / parts);
  return Array.from({ length: parts }, (_, i) => base + (i < total % parts ? 1 : 0));
}
