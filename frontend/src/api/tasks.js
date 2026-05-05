// src/api/tasks.js
const BASE = '/api/tasks'

const handle = async (res) => {
  const data = await res.json()
  if (!res.ok) throw new Error(data.error || 'Request failed')
  return data
}

export const getTasks     = ()         => fetch(BASE).then(handle)
export const createTask   = (body)     => fetch(BASE, { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify(body) }).then(handle)
export const updateTask   = (id, body) => fetch(`${BASE}/${id}`, { method: 'PUT',  headers: {'Content-Type':'application/json'}, body: JSON.stringify(body) }).then(handle)
export const deleteTask   = (id)       => fetch(`${BASE}/${id}`, { method: 'DELETE' }).then(handle)
export const toggleTask   = (task)     => updateTask(task.id, { completed: !task.completed })
