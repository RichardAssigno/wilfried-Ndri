export const success = message => window.adminToast(message || 'Enregistrement effectué.');

export function failure(error) {
    const response = error.response;
    const messages = Object.values(response?.data?.errors || {}).flat();
    const defaults = {
        401: 'Votre session a expiré. Rechargez la page.',
        403: 'Cette action n’est pas autorisée.',
        413: 'Cet envoi dépasse la taille autorisée.',
        419: 'Votre session a expiré. Rechargez la page.',
        429: 'Trop de tentatives. Patientez avant de réessayer.',
    };
    return window.adminAlert(defaults[response?.status] || messages.join('\n') ||
        (response?.status < 500 && response?.data?.message) ||
        (response ? 'Une erreur est survenue. Réessayez.' : 'Connexion interrompue. Vérifiez le résultat avant de réessayer.'));
}
