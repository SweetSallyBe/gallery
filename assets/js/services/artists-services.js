import {getAjaxResults} from "@/js/services/abstract-services";

/**
 * @param int numberOfWorks
 * @returns {Promise<axios.AxiosResponse<any>>}
 */
export function getArtists(numberOfResults) {
    return getAjaxResults('/api/artists?itemsPerPage=' + numberOfResults);
}

export function getArtistById(artistApiId) {
    return getAjaxResults(artistApiId);
}

