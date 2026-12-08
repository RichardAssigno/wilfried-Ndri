import { MessageCircle } from 'lucide-react';import { useSiteContent } from '../SiteContentContext';
export default function DynamicWhatsAppButton(){const {settings}=useSiteContent();return <a className="whatsapp" href={`https://wa.me/${String(settings.whatsapp||'').replace(/\D/g,'')}`} target="_blank" rel="noreferrer" aria-label="Contacter SOPHIS sur WhatsApp"><MessageCircle/></a>}
