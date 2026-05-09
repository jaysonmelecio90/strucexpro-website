import TutorialNavbar from '@/components/TutorialNavbar';
import UdemyPlayer from '@/components/UdemyPlayer';
import InProcessPanel from '@/components/InProcessPanel';
import Footer from '@/components/Footer';
import { getTutorialSections, getPackageByKey } from '@/lib/tutorials';

export const metadata = { title: 'StrucEx FEA Extract — Course' };
export const revalidate = 60;

export default async function FEATutorialPage() {
  const sections = await getTutorialSections('fea');
  const pkg = await getPackageByKey('fea');

  return (
    <>
      <TutorialNavbar brandSuffix="Ex FEA Extract" />

      <div className="HomeTutorial" id="HomeTutorial">
        <div className="container">
          <div className="main-txt">
            <h1><span>F</span>EA Extract — Tutorial Course</h1>
            <p className="text-secondary mb-0">Bridge FrameCe, STAAD, and ETABS results into StrucEx — step by step.</p>
          </div>
        </div>
      </div>

      {sections.length > 0
        ? <UdemyPlayer sections={sections} />
        : <InProcessPanel pkg={pkg} currentKey="fea" />
      }

      <Footer />
    </>
  );
}
