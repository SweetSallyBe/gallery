import {getAjaxResults} from "@/js/services/abstract-services";

/**
 * @param int numberOfWorks
 * @returns {Promise<axios.AxiosResponse<any>>}
 */
export function getWorks(numberOfResults) {
    return getAjaxResults('/api/works?itemsPerPage=' + numberOfResults);
}

