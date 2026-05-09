import { PrismaClient as ProjmanClient } from '@/generated/projman';
import { PrismaClient as LicenseClient } from '@/generated/license';

const g = globalThis;

export const projman = g.__projman ?? new ProjmanClient();
export const license = g.__license ?? new LicenseClient();

if (process.env.NODE_ENV !== 'production') {
  g.__projman = projman;
  g.__license = license;
}
