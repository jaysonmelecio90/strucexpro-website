import { projman } from './db';

const FALLBACK = {
  beam: [],
  slab: [
    { name: 'Getting Started', videos: [
      { id: 'R0L6Vc6Cjmc?si=ZgyMy4WZkRaZ-oBp', label: 'Open - (New, Open and Recent File)' },
    ]},
    { name: 'Sample Calculations', videos: [
      { id: '6v805af2pRQ?si=2y2qDbQWFx0fSHDF', label: 'Sample Calculation - (Older Version)' },
    ]},
  ],
  retaining: [
    { name: 'Getting Started', videos: [
      { id: 'V3zTV7sr6Mw?si=7OFjMABX_6X_bNNp', label: 'Open - (New, Open and Recent File)' },
    ]},
    { name: 'Sample Calculations', videos: [
      { id: 'Gv9V4EwAiCE?si=OSa1pRIbmDcpXuzS', label: 'Sample Calculation' },
    ]},
  ],
  fea: [],
};

export async function getTutorialSections(tutorialKey) {
  try {
    const rows = await projman.tutorial_videos.findMany({
      where: { tutorial_key: tutorialKey, is_active: 1 },
      orderBy: [{ section_order: 'asc' }, { lesson_order: 'asc' }, { id: 'asc' }],
    });
    if (rows.length === 0) return FALLBACK[tutorialKey] ?? [];

    const map = new Map();
    for (const r of rows) {
      if (!map.has(r.section_name)) map.set(r.section_name, { name: r.section_name, videos: [] });
      map.get(r.section_name).videos.push({
        id: r.video_youtube_id,
        label: r.label,
        duration: r.duration ?? '',
      });
    }
    return Array.from(map.values());
  } catch {
    return FALLBACK[tutorialKey] ?? [];
  }
}

export async function getAllPackages() {
  try {
    return await projman.strucexpackages.findMany({
      orderBy: [{ status: 'desc' }, { sort_order: 'asc' }, { moduleId: 'asc' }],
    });
  } catch {
    return [];
  }
}

export async function getPackageByKey(key) {
  try {
    return await projman.strucexpackages.findFirst({ where: { tutorial_key: key } });
  } catch {
    return null;
  }
}
