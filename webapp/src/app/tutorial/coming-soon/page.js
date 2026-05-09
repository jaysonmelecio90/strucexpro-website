import TutorialNavbar from '@/components/TutorialNavbar';
import InProcessPanel from '@/components/InProcessPanel';
import Footer from '@/components/Footer';
import { getPackageByKey } from '@/lib/tutorials';

export const dynamic = 'force-dynamic';

export async function generateMetadata({ searchParams }) {
  const sp = await searchParams;
  const key = sp?.key ?? '';
  const pkg = key ? await getPackageByKey(key) : null;
  return { title: `${pkg?.moduleName ?? 'Module'} — Coming Soon` };
}

export default async function ComingSoonPage({ searchParams }) {
  const sp = await searchParams;
  const key = sp?.key ?? '';
  const pkg = key ? await getPackageByKey(key) : null;

  return (
    <>
      <TutorialNavbar brandSuffix={pkg?.moduleName ?? 'Ex'} />

      <div className="HomeTutorial" id="HomeTutorial">
        <div className="container">
          <div className="main-txt">
            <h1><span>C</span>oming Soon</h1>
            <p className="text-secondary mb-0">Tutorial videos for this module are currently being recorded.</p>
          </div>
        </div>
      </div>

      <InProcessPanel pkg={pkg} currentKey={key} />

      <Footer />
    </>
  );
}
