'use server';
import { redirect } from 'next/navigation';
import { loginUser, registerUser } from '@/lib/auth';

export async function loginAction(_prev, formData) {
  const result = await loginUser({
    employeename: formData.get('usernameLogIn')?.toString().trim(),
    password: formData.get('passwordLogIn')?.toString() ?? '',
  });
  if (!result.ok) return { mode: 'login', error: result.error };
  redirect('/dashboard');
}

export async function registerAction(_prev, formData) {
  const result = await registerUser({
    software_id: formData.get('software_id')?.toString().trim(),
    employee_name: formData.get('employee_name')?.toString().trim(),
    designation: formData.get('designation')?.toString(),
    password: formData.get('password')?.toString() ?? '',
    password2: formData.get('password2')?.toString() ?? '',
  });
  if (!result.ok) return { mode: 'register', error: result.error };
  redirect('/dashboard');
}
