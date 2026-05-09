import { NextResponse } from 'next/server';
import { logoutUser } from '@/lib/auth';

async function handle(request) {
  await logoutUser();
  return NextResponse.redirect(new URL('/', request.url));
}

export const GET = handle;
export const POST = handle;
