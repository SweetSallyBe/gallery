import {getAjaxResults} from "@/js/services/abstract-services";

/**
 * @param int numberOfWorks
 * @returns {Promise<axios.AxiosResponse<any>>}
 */
export function getWorks(numberOfResults = 10, sortName = null, sortOrder = 'asc') {
    let url = '/api/works?itemsPerPage=' + numberOfResults;
    if (sortName){
        url += '&order[' + sortName+ ']=' + sortOrder;
    }
    return getAjaxResults(url);
}

