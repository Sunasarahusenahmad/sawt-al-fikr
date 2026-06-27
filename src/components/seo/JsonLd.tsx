/**
 * Renders one or more JSON-LD schema objects as a script tag (Doc 02 §8).
 * Server Component — schema is generated from trusted, server-side data.
 */
export function JsonLd({ data }: { data: object | object[] }) {
  return (
    <script
      type="application/ld+json"
      dangerouslySetInnerHTML={{ __html: JSON.stringify(data) }}
    />
  );
}
