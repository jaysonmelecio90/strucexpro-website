import TutorialNavbar from '@/components/TutorialNavbar';
import UdemyPlayer from '@/components/UdemyPlayer';
import InProcessPanel from '@/components/InProcessPanel';
import ImageCard from '@/components/ImageCard';
import Footer from '@/components/Footer';
import { getTutorialSections, getPackageByKey } from '@/lib/tutorials';
import { beamGallery } from '@/lib/galleries';

export const metadata = { title: 'StrucEx Beam — Course' };
export const revalidate = 60;

export default async function BeamTutorialPage() {
  const sections = await getTutorialSections('beam');
  const pkg = await getPackageByKey('beam');

  return (
    <>
      <TutorialNavbar brandSuffix="Ex Beam" />

      <div className="HomeTutorial" id="HomeTutorial">
        <div className="container">
          <div className="main-txt">
            <h1><span>S</span>trucEx Beam — Tutorial Course</h1>
            <p className="text-secondary mb-0">Master beam design from import to detailing, lesson by lesson.</p>
          </div>
        </div>
      </div>

      {sections.length > 0
        ? <UdemyPlayer sections={sections} />
        : <InProcessPanel pkg={pkg} currentKey="beam" />
      }

      <section className="report" id="report">
        <div className="container">
          <div className="main-txt">
            <h1><span>R</span>eport Samples</h1>
          </div>
          <div className="row g-3" style={{ marginTop: '1rem' }}>
            {beamGallery.map((g, i) => <ImageCard key={i} {...g} />)}
          </div>
        </div>
      </section>

      <Footer />
    </>
  );
}
