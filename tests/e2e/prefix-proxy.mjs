// Minimal stand-in for the production edge: serves the app under a path
// prefix and strips that prefix before forwarding (like Caddy's handle_path).
//   node prefix-proxy.mjs <listen-port> <upstream-origin> <prefix>
import http from 'node:http';

const [port, upstream, prefix] = process.argv.slice(2);
const target = new URL(upstream);

http.createServer((req, res) => {
  if (req.url !== prefix && !req.url.startsWith(prefix + '/')) {
    res.writeHead(404, { 'content-type': 'text/plain' }).end('not under ' + prefix);
    return;
  }
  const path = req.url.slice(prefix.length) || '/';
  const fwd = http.request({
    hostname: target.hostname, port: target.port, method: req.method, path,
    headers: { ...req.headers, host: req.headers.host, 'x-forwarded-prefix': prefix },
  }, (up) => { res.writeHead(up.statusCode, up.headers); up.pipe(res); });
  fwd.on('error', (e) => { res.writeHead(502).end(String(e)); });
  req.pipe(fwd);
}).listen(Number(port), '127.0.0.1', () => console.log(`prefix proxy :${port}${prefix} -> ${upstream}`));
