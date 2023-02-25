export const PATH_PHOTOS = '/uploads/works/'
export const URL_ARTISTS = '/artist/'

/**
 *
 * @param Array values
 * @returns {Array}
 */
export function randomize(values) {
    let index = values.length,
        randomIndex;
    // While there remain elements to shuffle.
    while (index != 0) {
        // Pick a remaining element.
        randomIndex = Math.floor(Math.random() * index);
        index--;

        // And swap it with the current element.
        [values[index], values[randomIndex]] = [values[randomIndex], values[index]];
    }

    return values;
}