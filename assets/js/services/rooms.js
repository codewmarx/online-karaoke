import { API_BASE } from "../config/app.js";
import { handleApiError } from "./error-handler.js";

    export async function createRoom(payload) {
        let response;

        try {
            response = await fetch(`${API_BASE}/api/rooms/create-room.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            });
        } catch {
            throw new Error(handleApiError('NO_INTERNET'));
        }

        let data;
        try {
            data = await response.json();
        } catch {
            throw new Error(handleApiError('SERVICE_UNAVAILABLE'));
        }
        
        if (!response || data?.success === false) {
            const err = new Error(handleApiError(data));
            err.retry_after = data.retry_after ?? null;
            throw err;
        }
        return data.data;
    }

    export async function getRoomInfo(code) {
        let response;

        try {
            response = await fetch(`${API_BASE}/api/rooms/room-info.php?code=${encodeURIComponent(code)}`);
        } catch {
            throw new Error(handleApiError('NO_INTERNET'));
        }

        let data;
        try {
            data = await response.json();
        } catch {
            throw new Error(handleApiError('SERVICE_UNAVAILABLE'));
        }

        if (!response || data?.success === false) {
            const err = new Error(handleApiError(data));
            throw err;
        }

        return data.data;
    }
