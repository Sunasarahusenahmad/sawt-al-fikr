'use client';

import { useState } from 'react';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { useTranslations, useLocale } from 'next-intl';
import type { Locale } from '@/constants/locales';
import { makeContactSchema, type ContactFormValues } from './schema';
import { submitContact } from '@/services/contact';
import { cn } from '@/lib/utils';

/**
 * Contact form (Doc 02 §4.7) — client island. RHF + Zod with localized
 * validation; posts through the mock services seam.
 */
export function ContactForm() {
  const t = useTranslations('contact');
  const locale = useLocale() as Locale;
  const [status, setStatus] = useState<'idle' | 'success' | 'error'>('idle');

  const schema = makeContactSchema({
    nameRequired: t('validation.nameRequired'),
    emailInvalid: t('validation.emailInvalid'),
    messageMin: t('validation.messageMin'),
  });

  const {
    register,
    handleSubmit,
    reset,
    formState: { errors, isSubmitting },
  } = useForm<ContactFormValues>({ resolver: zodResolver(schema) });

  async function onSubmit(values: ContactFormValues) {
    try {
      await submitContact({ ...values, language: locale });
      setStatus('success');
      reset();
    } catch {
      setStatus('error');
    }
  }

  if (status === 'success') {
    return (
      <div className="rounded-lg border border-success/30 bg-success-bg p-6 text-center">
        <h2 className="text-xl font-semibold text-success">
          {t('successTitle')}
        </h2>
        <p className="mt-2 text-ink">{t('successMessage')}</p>
      </div>
    );
  }

  const fieldClass =
    'w-full rounded-sm border border-line bg-surface px-4 py-2.5 text-ink placeholder:text-muted focus-visible:border-primary-light';
  const labelClass = 'mb-1.5 block text-sm font-semibold text-ink';
  const errorClass = 'mt-1 text-sm text-danger';

  return (
    <form onSubmit={handleSubmit(onSubmit)} noValidate className="space-y-5">
      <div>
        <label htmlFor="name" className={labelClass}>
          {t('name')} <span className="text-primary">*</span>
        </label>
        <input id="name" className={fieldClass} {...register('name')} />
        {errors.name && <p className={errorClass}>{errors.name.message}</p>}
      </div>

      <div>
        <label htmlFor="email" className={labelClass}>
          {t('email')} <span className="text-primary">*</span>
        </label>
        <input
          id="email"
          type="email"
          dir="ltr"
          className={fieldClass}
          {...register('email')}
        />
        {errors.email && <p className={errorClass}>{errors.email.message}</p>}
      </div>

      <div>
        <label htmlFor="subject" className={labelClass}>
          {t('subject')}
        </label>
        <input id="subject" className={fieldClass} {...register('subject')} />
      </div>

      <div>
        <label htmlFor="message" className={labelClass}>
          {t('message')} <span className="text-primary">*</span>
        </label>
        <textarea
          id="message"
          rows={5}
          className={cn(fieldClass, 'min-h-[120px] resize-y')}
          {...register('message')}
        />
        {errors.message && (
          <p className={errorClass}>{errors.message.message}</p>
        )}
      </div>

      {status === 'error' && (
        <p className="rounded-md bg-danger-bg px-4 py-3 text-sm text-danger">
          {t('errorMessage')}
        </p>
      )}

      <button
        type="submit"
        disabled={isSubmitting}
        className="rounded-md bg-primary px-6 py-3 font-semibold text-page transition-colors hover:bg-primary-light disabled:opacity-50"
      >
        {isSubmitting ? t('sending') : t('submit')}
      </button>
    </form>
  );
}
