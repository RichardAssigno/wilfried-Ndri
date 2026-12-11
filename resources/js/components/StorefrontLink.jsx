import { Link } from 'react-router-dom';

export function safeHeaderUrl(value) {
  if (typeof value !== 'string' || /[\s\x00-\x20\\]/.test(value)) return null;
  if (/^\/(?!\/)/.test(value) || /^#[\p{L}\p{N}_-]+$/u.test(value)) return value;
  try {
    const url = new URL(value);
    return ['http:', 'https:'].includes(url.protocol) ? value : null;
  } catch { return null; }
}

export default function StorefrontLink({ to, children, ...props }) {
  const href = safeHeaderUrl(to);
  if (!href) return null;
  return /^https?:\/\//i.test(href) || href.startsWith('#')
    ? <a href={href} {...props}>{children}</a>
    : <Link to={href} {...props}>{children}</Link>;
}
