import { redirect } from 'next/navigation';
import { getCurrentUser } from '@/lib/session';
import LicensePanel from '@/components/LicensePanel';
import DashboardClient from './DashboardClient';

export const metadata = { title: 'Project Dashboard' };
export const dynamic = 'force-dynamic';

export default async function DashboardPage() {
  const user = await getCurrentUser();
  if (!user) redirect('/login');

  return (
    <DashboardClient
      username={user.employeename}
      licensePanel={<LicensePanel employeename={user.employeename} />}
    />
  );
}
