import { formatMg, formatMl } from '../dose';

export function formatMgLeft(mgLeft: number, concentrationMgPerMl: number): string {
  const mlPart =
    concentrationMgPerMl > 0 ? ` (${formatMl(Math.abs(mgLeft) / concentrationMgPerMl)} mL)` : '';
  if (mgLeft < -1e-9) {
    return `${formatMg(Math.abs(mgLeft))} mg${mlPart} past the label`;
  }
  return `${formatMg(mgLeft)} mg${mlPart} left`;
}

export function perPersonDrawLine(people: { name: string; drawn_mg: number }[]): string | null {
  if (people.length < 2) {
    return null;
  }
  return people.map((person) => `${person.name} ${formatMg(person.drawn_mg)} mg`).join(' · ');
}