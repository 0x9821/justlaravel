import { build } from 'esbuild';
import { minify } from 'terser';
import { readFile, writeFile, mkdir } from 'node:fs/promises';
import { createHash } from 'node:crypto';
const manifest=JSON.parse(await readFile('forge-manifest.json','utf8'));
const protect=manifest.modules.includes('protect');
const compiled=await build({entryPoints:['resources/forge/admin.ts'],bundle:true,write:false,format:'iife',target:'es2020',sourcemap:false,minify:!protect});
async function productionCode(code) {
  if(!protect) return code;
  return (await minify(code,{compress:true,mangle:{toplevel:true},sourceMap:false,format:{comments:false}})).code;
}
const code=await productionCode(compiled.outputFiles[0].text);
const digest=createHash('sha256').update(code).digest('hex').slice(0,20);
await mkdir('public/forge-build',{recursive:true});
await writeFile('public/forge-build/admin-'+digest+'.js',code);
await writeFile('storage/app/forge-client.json',JSON.stringify({admin:'admin-'+digest+'.js'}));
if(protect){
  // Review output stays outside the document root until its integration is approved.
  await mkdir('storage/app/forge-protected',{recursive:true});
  for(const asset of manifest.reviewScripts){
    const source=await readFile('storage/app/forge-scripts/'+asset.file,'utf8');
    const compiled=await minify(source,{module:asset.module,compress:true,mangle:true,sourceMap:false,format:{comments:false}});
    await writeFile('storage/app/forge-protected/'+asset.file,compiled.code);
  }
}
