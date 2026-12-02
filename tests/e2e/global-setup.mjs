import { execSync } from 'node:child_process';

export default async function globalSetup() {
  if (process.env.RESET_CMD) {
    execSync(process.env.RESET_CMD, { stdio: 'inherit' });
  }
}
