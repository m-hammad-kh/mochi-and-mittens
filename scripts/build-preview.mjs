import { copyFileSync, lstatSync, mkdirSync, readdirSync, realpathSync, rmSync } from "node:fs";
import { dirname, extname, join } from "node:path";

const project = realpathSync(new URL("../", import.meta.url));
const output = join(project, "dist");
const htmlTypes = new Set([".html"]);
const assetTypes = new Set([".css", ".js", ".jpg", ".jpeg", ".png", ".svg", ".webp", ".ico", ".woff", ".woff2"]);

function publicFiles(source, destination, types) {
  if (!lstatSync(source).isDirectory()) {
    throw new Error(`Expected a normal directory: ${source}`);
  }

  const files = [];
  for (const entry of readdirSync(source, { withFileTypes: true })) {
    if (entry.name.startsWith(".")) continue;
    const from = join(source, entry.name);
    const to = join(destination, entry.name);
    if (entry.isSymbolicLink()) {
      throw new Error(`The preview cannot publish a symbolic link: ${from}`);
    }
    if (entry.isDirectory()) {
      files.push(...publicFiles(from, to, types));
    } else if (entry.isFile() && types.has(extname(entry.name).toLowerCase())) {
      files.push({ from, to });
    }
  }
  return files;
}

const files = [
  ...publicFiles(join(project, "preview"), output, htmlTypes),
  ...publicFiles(join(project, "assets"), join(output, "assets"), assetTypes)
];
if (!files.some(({ to }) => to === join(output, "index.html"))) {
  throw new Error("Create preview/index.html before building.");
}

// Clear generated output so older files cannot carry over into the deployment.
const previousOutput = lstatSync(output, { throwIfNoEntry: false });
if (previousOutput) {
  if (!previousOutput.isDirectory() || realpathSync(output) !== output) {
    throw new Error(`Refusing to replace an unexpected output path: ${output}`);
  }
  rmSync(output, { recursive: true });
}
for (const { from, to } of files) {
  mkdirSync(dirname(to), { recursive: true });
  copyFileSync(from, to);
}
console.log(`Built ${files.length} static preview files in dist/.`);
