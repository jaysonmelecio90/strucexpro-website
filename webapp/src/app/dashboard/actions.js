'use server';
import { revalidatePath } from 'next/cache';
import { redirect } from 'next/navigation';
import { projman } from '@/lib/db';
import { getCurrentUser } from '@/lib/session';

export async function linkHolderAction(formData) {
  const user = await getCurrentUser();
  if (!user) redirect('/login');

  const holder = formData.get('link_holder_name')?.toString().trim() ?? '';
  if (!holder) return;

  await projman.projman_user.update({
    where: { employeename: user.employeename },
    data: { program_holder_name: holder },
  });

  revalidatePath('/dashboard');
  redirect('/dashboard#licenses');
}

export async function unlinkHolderAction() {
  const user = await getCurrentUser();
  if (!user) redirect('/login');

  await projman.projman_user.update({
    where: { employeename: user.employeename },
    data: { program_holder_name: null },
  });

  revalidatePath('/dashboard');
  redirect('/dashboard#licenses');
}
