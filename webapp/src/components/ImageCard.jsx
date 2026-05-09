'use client';
import { useId, useState } from 'react';

export default function ImageCard({ imgUrl, title, colSize = 'col-md-3', height = '430px' }) {
  const id = useId().replace(/:/g, '');
  const [show, setShow] = useState(false);
  const modalId = `modal_${id}`;

  return (
    <div className={`${colSize} py-3 py-md-0`}>
      <div className={`modal fade${show ? ' show d-block' : ''}`} id={modalId} tabIndex="-1" aria-hidden={!show} style={show ? { backgroundColor: 'rgba(0,0,0,0.5)' } : undefined}>
        <div className="modal-dialog modal-dialog-centered modal-lg">
          <div className="modal-content">
            <div className="modal-body text-center">
              <img src={imgUrl} alt={title} className="img-fluid" onClick={() => setShow(false)} />
            </div>
          </div>
        </div>
      </div>

      <div className="card shadow-sm" onClick={() => setShow(true)} style={{ cursor: 'pointer' }}>
        <img src={imgUrl} alt={title} height={height} className="card-img-top" />
      </div>
      <p className="text-center mt-2"><strong>{title}</strong></p>
    </div>
  );
}
