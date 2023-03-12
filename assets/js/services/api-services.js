import {API_EMAIL, API_TOKEN, getAjaxResults} from "@/js/services/abstract-services";
import axios from "axios";

/**
 * @param int numberOfWorks
 * @returns {Promise<axios.AxiosResponse<any>>}
 */
export function getArtistUrl(artistId) {
    let path = 'app_artist_single';
    let myEncodedSlug = btoa(artistId);
    let encodedPath = btoa(path);
    let url = '/api2/get-url/' + encodedPath + '/' + myEncodedSlug;

    // let result =  getAjaxResults('/api2/get-url/' + encodedPath + '/' + myEncodedSlug);
    // console.log(result)

    const response = axios.get(url, {
        headers: {
            email: API_EMAIL,
            'X-AUTH-TOKEN': API_TOKEN
        }
    });
    return response;
}

export function getArtistById(artistApiId) {
    return getAjaxResults(artistApiId);
}

