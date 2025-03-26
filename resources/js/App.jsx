import * as React from 'react'
import { BrowserRouter, Route, Routes } from 'react-router-dom'
import Layout from './layout/Layout'
import MidwayTallyData from './pages/MidwayTallyData'
import RawDataRequest from './pages/RawDataRequest'
import LogRecord from './pages/LogRecord'
import GamkioskTallyData from './pages/GamkioskTallyData'

const App = () => {
  // TODO: include authentication
  return (
    <BrowserRouter>
      <Routes>
        <Route path="/" element={<Layout />}>
          <Route path="/" element={<MidwayTallyData />}></Route>
          <Route path="/midway" element={<MidwayTallyData />}></Route>
          <Route path="/gamkiosk" element={<GamkioskTallyData />}></Route>
          <Route path="/raw" element={<RawDataRequest />}></Route>
          <Route path="/log-record" element={<LogRecord />}></Route>
        </Route>
      </Routes>
    </BrowserRouter>
  )
}

export default App