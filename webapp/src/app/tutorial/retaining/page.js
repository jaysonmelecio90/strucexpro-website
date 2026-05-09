import TutorialNavbar from '@/components/TutorialNavbar';
import UdemyPlayer from '@/components/UdemyPlayer';
import InProcessPanel from '@/components/InProcessPanel';
import ImageCard from '@/components/ImageCard';
import Footer from '@/components/Footer';
import { getTutorialSections, getPackageByKey } from '@/lib/tutorials';
import { retainingWallGallery } from '@/lib/galleries';

export const metadata = { title: 'StrucEx Retaining Wall — Course' };
export const revalidate = 60;

export default async function RetainingTutorialPage() {
  const sections = await getTutorialSections('retaining');
  const pkg = await getPackageByKey('retaining');

  return (
    <>
      <TutorialNavbar brandSuffix="Ex Retaining Wall" />

      <div className="HomeTutorial" id="HomeTutorial">
        <div className="container">
          <div className="main-txt">
            <h1><span>S</span>trucEx Retaining Wall — Tutorial Course</h1>
            <p className="text-secondary mb-0">Design cantilever and gravity retaining walls efficiently and safely.</p>
          </div>
        </div>
      </div>

      {sections.length > 0
        ? <UdemyPlayer sections={sections} />
        : <InProcessPanel pkg={pkg} currentKey="retaining" />
      }

      <section className="report" id="report">
        <div className="container">
          <div className="main-txt">
            <h1><span>R</span>eport Samples</h1>
          </div>
          <div className="row g-3" style={{ marginTop: '1rem' }}>
            {retainingWallGallery.map((g, i) => <ImageCard key={i} {...g} />)}
          </div>
        </div>
      </section>

      <Footer />
    </>
  );
}
