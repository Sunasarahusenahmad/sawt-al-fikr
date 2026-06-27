import type { Locale } from '@/constants/locales';
import { mockLatency } from './http/mode';

/** Contact submission payload (Doc 06 §8.1). */
export interface ContactSubmission {
  name: string;
  email: string;
  subject?: string;
  message: string;
  language: Locale;
}

export interface SubmitResult {
  id: string;
  status: 'new';
}

/**
 * Submit a contact message (Doc 06 §8.1). Mock implementation returns a
 * created record; the real API posts to the backend (Phase 4) behind the
 * same signature.
 */
export async function submitContact(
  data: ContactSubmission
): Promise<SubmitResult> {
  await mockLatency(400);
  // Mock persistence — log for visibility during development.
  if (process.env.NODE_ENV !== 'production') {
    console.info('[mock] contact submission', data);
  }
  return { id: `ct_${Date.now()}`, status: 'new' };
}
