import axios from "axios";

export const API_EMAIL = 'front@sweetsally.be';
export const API_TOKEN = 'acbefbbac194ea80dd5a27d5d0ce21e616d8e4045dba57aa4bcbce810e545b9714c99f870cd9b7ddc442351b92179ffade2aa348f52fa2391b7cfdc991b997aa-1676210855';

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

export function getColspans(index) {
    let vals = [
        'col-span-2',
        'col-span-1',
        'col-span-1',
        'col-span-2',
    ]
    return vals[index % 4];
}

export function getResponse(url) {
    const response = axios.get(url, {
        headers: {
            email: 'front@sweetsally.be',
            'X-AUTH-TOKEN': 'acbefbbac194ea80dd5a27d5d0ce21e616d8e4045dba57aa4bcbce810e545b9714c99f870cd9b7ddc442351b92179ffade2aa348f52fa2391b7cfdc991b997aa-1676210855'
        }
    });
    console.log(response.data);
    // return response.data['hydra:member'];
}

export function getAxiosHeaders() {
    const headers = {
        email: 'front@sweetsally.be',
        'X-AUTH-TOKEN': 'acbefbbac194ea80dd5a27d5d0ce21e616d8e4045dba57aa4bcbce810e545b9714c99f870cd9b7ddc442351b92179ffade2aa348f52fa2391b7cfdc991b997aa-1676210855'
    };
    return headers;
}