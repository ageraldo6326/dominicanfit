// FF-06.2. Por defecto solo revisa. Nunca reemplaza archivos existentes.
import { dirname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import { lstatSync, mkdirSync, readFileSync, writeFileSync } from 'node:fs';

const source = dirname(fileURLToPath(import.meta.url));
const root = resolve(source, '../../../../..');
const prefix = 'docs/dominicanfit/diseno/futuristic-fitness/acceso';
const files = [
  'public/dominicanfit/acceso/atletas-ff.webp',
  'public/dominicanfit/acceso/marca.svg',
  'public/dominicanfit/acceso/manrope.woff2',
  'public/dominicanfit/acceso/manrope-LICENSE.txt',
  'resources/css/df-acceso-ff.css',
  'resources/views/components/dominicanfit/acceso-ff.blade.php',
  'resources/views/components/dominicanfit/enlace-privacidad-ff.blade.php',
  'resources/views/components/dominicanfit/mostrar-clave-ff.blade.php',
];

function check(path, directory) {
  const stat = lstatSync(path, { throwIfNoEntry: false });
  if (!stat) return false;
  if (stat.isSymbolicLink() || !(directory ? stat.isDirectory() : stat.isFile())) {
    throw new Error('Ruta incompatible o enlace simbólico: ' + path);
  }
  return true;
}

function inspect(relative) {
  let path = root;
  const pieces = relative.split('/');
  for (const part of pieces.slice(0, -1)) {
    path = join(path, part);
    if (!check(path, true)) return false;
  }
  return check(join(root, relative), false);
}

function run() {
  const args = process.argv.slice(2);
  if (args.length > 1 || (args.length && args[0] !== '--aplicar')) {
    throw new Error('Uso: node ' + prefix + '/instalar.mjs [--aplicar]');
  }
  if (join(root, prefix) !== source || !inspect('artisan') || !inspect('composer.json')
      || !check(join(root, 'public'), true) || !check(join(root, 'resources'), true)) {
    throw new Error('Extrae el ZIP junto a artisan. Comprueba que existe ' + prefix + ' en la raíz de Laravel.');
  }
  const pending = [];
  let conflict = false;
  for (const file of files) {
    if (!inspect(prefix + '/' + file)) throw new Error('Falta el origen ' + file);
    const data = readFileSync(join(source, file));
    if (!data.length) throw new Error('Origen vacío: ' + file);
    if (!inspect(file)) {
      pending.push({ file, data });
      console.log('Falta   ', file);
    } else if (data.equals(readFileSync(join(root, file)))) {
      console.log('Idéntico', file);
    } else {
      conflict = true;
      console.error('Difiere ', file);
    }
  }
  if (conflict) throw new Error('Hay diferencias locales. No se copió ningún archivo. Revisa INTEGRAR.md.');
  if (!args.length) {
    console.log('Solo diagnóstico. Archivos pendientes: ' + pending.length);
    return;
  }
  for (const { file, data } of pending) {
    const target = join(root, file);
    inspect(file);
    mkdirSync(dirname(target), { recursive: true });
    writeFileSync(target, data, { flag: 'wx' });
    console.log('Creado  ', file);
  }
  console.log('Archivos creados: ' + pending.length + '. Continúa con el CSS y las vistas según el prompt.');
}

try {
  run();
} catch (error) {
  console.error(error.message);
  process.exitCode = 1;
}
