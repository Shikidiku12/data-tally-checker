import { Box, Button, Checkbox, Grid, Grid2, InputLabel, ListItemText, MenuItem, OutlinedInput, Paper, Select, SelectChangeEvent, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, TextField, Typography, useTheme } from '@mui/material';
import axios from 'axios';
import React, { useEffect, useState } from 'react';
import dayjs, { Dayjs } from 'dayjs';
import { DatePicker, DateTimePicker, LocalizationProvider } from '@mui/x-date-pickers';
import { AdapterDayjs } from '@mui/x-date-pickers/AdapterDayjs';

const AggregatedGamesRawDataRequest = () => {
  const [data, setData] = useState([]);
  const [platform, setPlatform] = useState('midway')
  const [startDate, setStartDate] = useState<Dayjs | null>(null);
  const [endDate, setEndDate] = useState<Dayjs | null>(null);

  const handleSearch = () => {
    const formattedStartDate = startDate ? startDate.format('YYYY-MM-DD HH:mm:ss') : '';
    const formattedEndDate = endDate ? endDate.format('YYYY-MM-DD HH:mm:ss') : '';

    axios.get(`${import.meta.env.VITE_API_URL}/api/raw-data/aggregated-games`, {
      params: {
        startDate: formattedStartDate,
        endDate: formattedEndDate,
      }
    })
      .then(response => {
        setData(response.data);
      })
      .catch(error => {
        console.error("Error fetching data:", error);
      });
  };

  console.log(data);

  return (
    <Box sx={{ p: "1rem" }}>
      <Typography sx={{ mb: "1rem", fontWeight: 500, fontSize: "1.2rem" }}>Raw Data Pull</Typography>
      <Box sx={{ px: "1rem" }}>
        <Grid2 container spacing={2}>
          <Grid item xs={4}>
            <Box>
              <InputLabel id="start-date">Start Date</InputLabel>
              <LocalizationProvider dateAdapter={AdapterDayjs}>
                <DateTimePicker
                  label="Start Date"
                  onChange={(newValue) => setStartDate(newValue)} />
              </LocalizationProvider>
            </Box>
          </Grid>
          <Grid item xs={4}>
            <Box>
              <InputLabel id="end-date">End Date</InputLabel>
              <LocalizationProvider dateAdapter={AdapterDayjs}>
                <DateTimePicker
                  label="End Date"
                  onChange={(newValue) => setEndDate(newValue)} />
              </LocalizationProvider>
            </Box>
          </Grid>
          <Grid item xs={4}>
            <Box>
              <InputLabel id="demo-simple-select-label">Age</InputLabel>
              <Select
                labelId="demo-simple-select-label"
                id="demo-simple-select"
                value={platform}
                label="Platform"
                onChange={(e) => setPlatform(e.target.value)}
                defaultValue='midway'
              >
                <MenuItem value={'midway'}>Midway</MenuItem>
                <MenuItem value={'gamkiosk'}>Gamkiosk</MenuItem>
              </Select>
            </Box>
          </Grid>
        </Grid2>
        <Button variant="contained" onClick={handleSearch} sx={{ my: '1rem' }}>Search</Button>
        <TableContainer component={Paper}>
          <Table sx={{ minWidth: 650 }} size="small" aria-label="a dense table">
            <TableHead>
              <TableRow>
                <TableCell>Date</TableCell>
                <TableCell align="right">Currency</TableCell>
                <TableCell align="right">Username</TableCell>
                <TableCell align="right">Game</TableCell>
                <TableCell align="right">Bet</TableCell>
                <TableCell align="right">Win</TableCell>
                <TableCell align="right">Progressive Bet</TableCell>
                <TableCell align="right">Progressive Win</TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {data.map((row, key) => (
                <TableRow
                  key={key}
                  sx={{ '&:last-child td, &:last-child th': { border: 0 } }}
                >
                  <TableCell component="th" scope="row">{row.gamehour}</TableCell>
                  <TableCell align="right">{row.currencycode}</TableCell>
                  <TableCell align="right">{row.username}</TableCell>
                  <TableCell align="right">{row.gamename}</TableCell>
                  <TableCell align="right">{row.totalbets}</TableCell>
                  <TableCell align="right">{row.totalwins}</TableCell>
                  <TableCell align="right">{row.progressiveshare}</TableCell>
                  <TableCell align="right">{row.jackpotwins}</TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </TableContainer>
      </Box>
    </Box>
  )
}

export default AggregatedGamesRawDataRequest