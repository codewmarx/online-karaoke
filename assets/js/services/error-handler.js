
const errorMap = {
    NO_INTERNET: 'No internet connection. Please try again.',
    SERVICE_UNAVAILABLE: 'Service temporarily unavailable',
    /**
     * SERVICE TEMPORARY UNAVAILABLE || 
     * SERVICE TEMPORARILY UNAVAILABLE
     */
};

export function handleApiError(errorData) {
    if(typeof errorData === 'string') {
        return errorMap[errorData] ?? 'Unexpected error occured';
    }

    // if (errorData?.retry_after) {
    //     return `${errorData.error}. Try again in ${errorData.retry_after} seconds`;
    // }s
    
    if (errorData?.error) {
        return errorData.error;
    }

    return 'Unexpected error occured';
}