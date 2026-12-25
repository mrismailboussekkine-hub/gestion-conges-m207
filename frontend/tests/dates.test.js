import assert from 'node:assert';
import test from 'node:test';
import { choisirAnnee, ecrireJours, formatDate, nombreDeJours } from '../src/dates.js';

test('compte le premier et le dernier jour', () => {
  assert.equal(nombreDeJours('2027-01-10', '2027-01-10'), 1);
  assert.equal(nombreDeJours('2027-01-10', '2027-01-12'), 3);
});

test("compte un congé qui passe d'une année à l'autre", () => {
  assert.equal(nombreDeJours('2026-12-31', '2027-01-05'), 6);
});

test('compte juste pendant le changement d\'heure', () => {
  assert.equal(nombreDeJours('2027-03-27', '2027-03-29'), 3);
});

test('écrit la date et les jours en français', () => {
  assert.equal(formatDate('2027-01-04'), '04/01/2027');
  assert.equal(ecrireJours(1), '1 jour');
  assert.equal(ecrireJours(10.5), '10,5 jours');
});

test("affiche l'année en cours, sinon la prochaine", () => {
  assert.equal(choisirAnnee([2028, 2027], 2026), 2027);
  assert.equal(choisirAnnee([2028, 2027], 2028), 2028);
  assert.equal(choisirAnnee([2027], 2030), 2027);
  assert.equal(choisirAnnee([], 2026), 2026);
});
