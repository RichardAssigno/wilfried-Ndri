const defaults = {
  whatsapp: '2250700000000', email: 'contact@sophisofficiel.ci',
  instagram: 'https://www.instagram.com/sophisofficiel',
  zaady: 'https://www.instagram.com/zaadyfashionday',
};
const injected = window.SOPHIS_CONFIG || {};
export const sophisConfig = { ...defaults, ...injected, email: injected.contact_email || defaults.email, zaady: injected.zaady_instagram || defaults.zaady };
export const whatsappUrl = `https://wa.me/${String(sophisConfig.whatsapp).replace(/\D/g, '')}`;
