import { MessageCircle } from 'lucide-react';
import { whatsappUrl } from '../config';
export default function WhatsAppButton(){return <a className="whatsapp" href={whatsappUrl} target="_blank" rel="noreferrer" aria-label="Contacter SOPHIS sur WhatsApp"><MessageCircle/></a>}
