import * as React from 'react'
import { BrowserRouter, Route, Routes } from 'react-router-dom'
import Layout from './layout/Layout'
import AggregatedGamesMidwayTallyData from './pages/AggregatedGamesMidwayTallyData'
import AggregatedGamesRawDataRequest from './pages/AggregatedGamesRawDataRequest'
import LogRecord from './pages/LogRecord'
import PlayerStatsRawDataRequest from './pages/PlayerStatsRawDataRequest'
import PlayerStatsMidwayTallyData from './pages/PlayerStatsMidwayTallyData'

const App = () => {
  // TODO: include authentication
  return (
    <BrowserRouter>
      <Routes>
        <Route path="/" element={<Layout />}>
          <Route path="/" element={<AggregatedGamesMidwayTallyData />}></Route>
          <Route path="/data-tally/midway/aggregated-games" element={<AggregatedGamesMidwayTallyData />}></Route>
          <Route path="/data-tally/midway/playerstats" element={<PlayerStatsMidwayTallyData />}></Route>
          <Route path="/raw/aggregated-games" element={<AggregatedGamesRawDataRequest />}></Route>
          <Route path="/raw/playerstats" element={<PlayerStatsRawDataRequest />}></Route>
          <Route path="/log-record" element={<LogRecord />}></Route>
        </Route>
      </Routes>
    </BrowserRouter>
  )
}

export default App