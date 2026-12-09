// Ejecutar con Node.js. No necesita paquetes ni conexión.
import {existsSync, mkdirSync, readFileSync, writeFileSync} from "node:fs";
import {fileURLToPath} from "node:url";
import path from "node:path";
const html=readFileSync(new URL("../referencia/interfaz.html",import.meta.url),"utf8");
const data=JSON.parse(html.match(/<script type="application\/json" id="df-media">([^<]+)<\/script>/)[1]);
const dst=path.resolve(process.argv[2]||fileURLToPath(new URL("../recursos/",import.meta.url)));
const files=["marca.svg","torso.webp","perfil-hombre.webp","perfil-mujer.webp","manrope.woff2","manrope-LICENSE.txt"];
const expected=files.map(name=>[path.join(dst,name),Buffer.from(data[name].split(",")[1],"base64")]);
for (const [f,b] of expected) if(existsSync(f)&&!readFileSync(f).equals(b))throw new Error("Se conserva el archivo diferente. Elige otra carpeta para "+f);
mkdirSync(dst,{recursive:true});
for(const [f,b] of expected) if(!existsSync(f))writeFileSync(f,b,{flag:"wx"});
console.log("6 recursos verificados en "+dst);
