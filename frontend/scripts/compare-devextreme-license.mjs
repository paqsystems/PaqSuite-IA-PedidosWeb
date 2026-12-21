import { execSync } from 'node:child_process';
import { loadEnv } from 'vite';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const envKey = loadEnv('mobile', root, '').VITE_DEVEXPRESS_LICENSE_KEY?.replace(/^['"]|['"]$/g, '') ?? '';
const cliKey = execSync('node node_modules/devextreme/bin/devextreme-license.js', {
  cwd: root,
  encoding: 'utf8',
}).trim();

console.log('env_len', envKey.length, 'cli_len', cliKey.length, 'equal', envKey === cliKey);