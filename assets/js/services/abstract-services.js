export const API_EMAIL = 'front@sweetsally.be';
export const API_TOKEN = 'acbefbbac194ea80dd5a27d5d0ce21e616d8e4045dba57aa4bcbce810e545b9714c99f870cd9b7ddc442351b92179ffade2aa348f52fa2391b7cfdc991b997aa-1676210855';

import axios from "axios";

/**
 * @param string url
 * @returns {Promise<axios.AxiosResponse<any>>}
 */
export function getAjaxResults(url) {
    const response = axios.get(url, {
        headers: {
            email: API_EMAIL,
            'X-AUTH-TOKEN': API_TOKEN
        }
    });
    return response;
}