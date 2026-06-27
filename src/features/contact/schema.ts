import { z } from 'zod';

/** Contact form schema (Doc 02 §1 — Zod as the single source of validation).
 *  Messages are injected from i18n so errors are localized (Doc 04 §7). */
export interface ContactMessages {
  nameRequired: string;
  emailInvalid: string;
  messageMin: string;
}

export function makeContactSchema(m: ContactMessages) {
  return z.object({
    name: z.string().trim().min(1, m.nameRequired),
    email: z.string().trim().email(m.emailInvalid),
    subject: z.string().trim().max(200).optional(),
    message: z.string().trim().min(10, m.messageMin),
  });
}

export type ContactFormValues = z.infer<ReturnType<typeof makeContactSchema>>;
